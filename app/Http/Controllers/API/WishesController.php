<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class WishesController extends Controller
{
    public function wishe(Request $request)
    {
        $client = auth('client')->user();
        if (!$client) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $rules = [
            'course_ids'          => 'required_without_all:research_ids,consultation_ids|array',
            'course_ids.*'        => 'exists:courses,id',
            'research_ids'        => 'required_without_all:course_ids,consultation_ids|array',
            'research_ids.*'      => 'exists:researches,id',
            'consultation_ids'    => 'required_without_all:course_ids,research_ids|array',
            'consultation_ids.*'  => 'exists:consultations,id',
        ];

        $messages = [
            'course_ids.required_without_all'       => 'يجب عليك تحديد الكورسات المرغوبة',
            'course_ids.array'                      => 'يجب عليك تحديد الكورسات المرغوبة',
            'research_ids.required_without_all'     => 'يجب عليك تحديد الأبحاث المرغوبة',
            'research_ids.array'                    => 'يجب عليك تحديد الأبحاث المرغوبة',
            'consultation_ids.required_without_all' => 'يجب عليك تحديد الاستشارات المرغوبة',
            'consultation_ids.array'                => 'يجب عليك تحديد الاستشارات المرغوبة',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status'        => 'failed',
                'message'       => $validator->errors()->first(),
            ], 422);
        }

        // Handle courses
        if ($request->has('course_ids')) {
            foreach ($request->course_ids as $course_id) {
                $existingWish = $client->coursesWishes()->where('course_id', $course_id)->first();
                if ($existingWish) {
                    $client->coursesWishes()->detach($course_id);
                } else {
                    $client->coursesWishes()->attach($course_id);
                }
            }
        }

        // Handle researches
        if ($request->has('research_ids')) {
            foreach ($request->research_ids as $research_id) {
                $existingWish = $client->researchWishes()->where('research_id', $research_id)->first();
                if ($existingWish) {
                    $client->researchWishes()->detach($research_id);
                } else {
                    $client->researchWishes()->attach($research_id);
                }
            }
        }

        // Handle consultations
        if ($request->has('consultation_ids')) {
            foreach ($request->consultation_ids as $consultation_id) {
                $existingWish = $client->consultationWishes()->where('consultation_id', $consultation_id)->first();
                if ($existingWish) {
                    $client->consultationWishes()->detach($consultation_id);
                } else {
                    $client->consultationWishes()->attach($consultation_id);
                }
            }
        }
        // Fetch the updated wish list
        $updatedWishes = [
            'courses'       => $client->coursesWishes()->get(),
            'researches'    => $client->researchWishes()->get(),
            'consultations' => $client->consultationWishes()->get(),
        ];

        return response()->json([
            'status'   => 'success',
            'message'  => 'updated in wishes successfully',
            'data' => $updatedWishes,
        ], 200);
    }

    public function getWishes()
    {

        $client = auth('client')->user();
        if (!$client) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $wishes = [
            'courses'       => $client->coursesWishes()->get(),
            'researches'    => $client->researchWishes()->get(),
            'consultations' => $client->consultationWishes()->get(),
        ];

        return response()->json([
            'status'   => 'success',
            'message'  => 'fetched wishes successfully',
            'data' => $wishes,
        ], 200);
    }
}
