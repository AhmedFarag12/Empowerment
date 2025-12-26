<?php

namespace App\Http\Controllers\API;

use App\Models\Coupon;
use App\Models\Course;
use App\Models\Package;
use App\Models\Research;
use Illuminate\Http\Request;
use App\Models\ConsultationTime;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SubsrcibesController extends Controller
{
    public function subscribe(Request $request)
    {
        $rules = [
            'courses' => 'array',
            'packages' => 'array',
            'researches' => 'array',
            'consultations' => 'array',
            'courses.*' => 'integer',
            'packages.*' => 'integer',
            'researches.*' => 'integer',
            'consultations.*' => 'integer',
            'consultation_times' => 'array',
            'consultation_times.*' => 'integer|exists:consultation_times,id',
            'coupon' => 'nullable|string|exists:coupons,code',
        ];

        $messages = [
            'coupon.exists' => __('lang.invalid_coupon'),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $client = auth('client')->user();
        $totalPrice = 0;

        // Initialize array to track new subscriptions
        $subscriptions = [
            'courses' => [],
            'packages' => [],
            'researches' => [],
            'consultations' => [],
        ];



        // ✅ Process Courses
        $courseIds = $request->input('courses', []);
        $validCourses = Course::whereIn('id', $courseIds)->get();

        foreach ($validCourses as $course) {
            // Check if the client is already subscribed
            if ($client->courses()->where('course_id', $course->id)->exists()) {
                return response()->json(['status' => 'failed', 'message' => 'You are already subscribed to this course'], 422);
            }
            try {
                // Attach course if not already subscribed
                $client->courses()->attach($course->id, ['type' => 'course']);
                $totalPrice += $course->after_price;
                $subscriptions['courses'][] = $course;
            } catch (\Exception $e) {
                return response()->json(['status' => 'failed', 'message' => 'An error occurred while subscribing to this course'], 422);
            }
        }



        // ✅ Calculate Researches Price
        $researchIds = $request->input('researches', []);
        $validResearches = Research::whereIn('id', $researchIds)->get();

        foreach ($validResearches as $research) {
            // Check if the client is already subscribed
            if ($client->researches()->where('research_id', $research->id)->exists()) {
                return response()->json(['status' => 'failed', 'message' => 'You are already subscribed to this research'], 422);
            }
            try {
                // Attach research if not already subscribed
                $client->researches()->attach($research->id, ['type' => 'research']);
                $totalPrice += $research->after_price;
                $subscriptions['researches'][] = $research;
            } catch (\Exception $e) {
                return response()->json(['status' => 'failed', 'message' => 'An error occurred while subscribing to this research'], 422);
            }
        }


        // ✅ Process Packages
        $packageIds = $request->input('packages', []);
        $existingPackages = $client->packages()->pluck('package_id')->toArray();
        $newPackageIds = array_diff($packageIds, $existingPackages);

        if (!empty($newPackageIds)) {
            $validPackages = Package::whereIn('id', $newPackageIds)->get();
            foreach ($validPackages as $package) {
                if (!$client->packages()->where('package_id', $package->id)->exists()) {
                    $client->packages()->attach($package->id, ['type' => 'package']);
                    $totalPrice += $package->price;
                    $subscriptions['packages'][] = $package;

                    // Add all package courses (if not already subscribed)
                    foreach ($package->courses as $course) {
                        if (!$client->courses()->where('course_id', $course->id)->exists()) {
                            $client->courses()->attach($course->id, ['type' => 'course']);
                        }
                    }
                }
            }
        }

         // Process Consultations - Modified to allow multiple clients
         $consultationTimeIds = $request->input('consultation_times', []);
         $consultationTimes = ConsultationTime::whereIn('id', $consultationTimeIds)
             ->with(['consultationDate.consultation'])
             ->get();

         foreach ($consultationTimes as $time) {
             // Check if the time slot is still available
             if ($time->is_available) {
                 $consultation = $time->consultationDate->consultation;

                 // Check if client has already booked this specific time slot
                 $existingBooking = $client->consultations()
                     ->where('consultation_id', $consultation->id)
                     ->where('consultation_time_id', $time->id)
                     ->exists();

                 if ($existingBooking) {
                     return response()->json([
                         'status' => 'failed',
                         'message' => __('lang.You have already booked this consultation time slot')
                     ], 422);
                 }

                 try {
                     // Attach the consultation with the specific time slot
                     $client->consultations()->attach($consultation->id, [
                         'type' => 'consultation',
                         'consultation_time_id' => $time->id,
                         'consultation_date_id' => $time->consultation_date_id
                     ]);

                     // Update time slot availability
                     $time->update(['is_available' => false]);

                     $totalPrice += $consultation->after_price;
                     $subscriptions['consultations'][] = $consultation;
                 } catch (\Exception $e) {
                     return response()->json([
                         'status' => 'failed',
                         'message' => __('lang.Error occurred while booking the consultation')
                     ], 422);
                 }
             } else {
                 return response()->json([
                     'status' => 'failed',
                     'message' => __('lang.Selected consultation time is no longer available')
                 ], 422);
             }
         }



        // ✅ Apply Coupon Discount if Provided
        $finalPrice = $totalPrice;
        if ($request->has('coupon')) {
            $coupon = Coupon::where('code', $request->coupon)
                ->where('status', '1')
                ->where('expire_date', '>=', now())
                ->where('remaining', '>', 0)
                ->first();

            if (!$coupon) {
                return response()->json(['status' => 'failed', 'message' => 'Invalid or expired coupon.'], 422);
            }

            // Apply discount
            $discountAmount = ($coupon->type == '1')
                ? ($coupon->value / 100) * $totalPrice // Percentage Discount
                : $coupon->value; // Fixed Discount

            $finalPrice = max(0, $totalPrice - $discountAmount);

            // Reduce Coupon Usage Count
            $coupon->decrement('remaining');
        }

        return response()->json([
            'status' => 'success',
            'message' => __('lang.Subscription completed successfully'),
            'original_price' => $totalPrice,
            'final_price' => $finalPrice,
            'discount_applied' => isset($discountAmount) ? $discountAmount : 0,
            'subscribed_courses' => $client->courses()->get(),
            'subscribed_packages' => $client->packages()->get(),
            'subscribed_researches' => $client->researches()->get(),
            'subscribed_consultations' => $client->consultations()->get(),
            'new_subscriptions' => $subscriptions,
        ], 200);
    }
}
