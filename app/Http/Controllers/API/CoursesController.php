<?php

namespace App\Http\Controllers\API;

use App\Models\Course;
use App\Models\Subscribe;
use App\Models\Client;
use App\Models\CourseReview;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class CoursesController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('lessons.lectures')->when($request->filled('type'), function ($q) use ($request) {
            return $q->where('type', $request->input('type'));
        });

        $newCourses = (clone $query)
        ->orderBy('created_at', 'desc')
        ->get();

       $mostPopular = (clone $query)
        ->orderBy('average_rate', 'desc')
        ->get();

        return response()->json([
            'status' => 'success',
            'new_courses'   => $newCourses,
            'most_popular'  => $mostPopular


        ], 200);
    }

    public function show(Request $request)
    {
        $rules = [
            'course_id'                 => 'required|exists:courses,id',
        ];

        $messages = [
            'course_id.required'        => __('lang.course_id-required') ,
            'course_id.exists'          => __('lang.course_id-exists'),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ( $validator->fails() ) {
            return response()->json( [
                'status'    => 'failed',
                'message'   => $validator->errors()->first(),
            ] , 422 );
        }

        $course = Course::with([
                'lessons.lectures' => function ($query) {
                    $query->select('id', 'lesson_id', 'duration', 'start_time', 'video', 'student_link')
                    ->with('documents');
                },
                'reviews.client',
            ])->where('id', $request->course_id)->first();


        return response()->json([
            'status'   => 'success',
            'course'   =>  $course
        ] , 200 );
    }
    public function createReview( Request $request )
    {
        $rules = [
            'course_id'         => 'required|exists:courses,id',
            'rating'            => 'required|in:1,2,3,4,5',
            'review'            => 'required'
        ];

        $messages = [
            'course_id.required'        => __('lang.course_id-required') ,
            'course_id.exists'          => __('lang.course_id-exists'),
            'rating.required'           => __('lang.rating-required'),
            'rating.in'                 => __('lang.rating-in'),
            'review.required'           => __('lang.review-required')
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ( $validator->fails() ) {
            return response()->json( [
                'status'    => 'failed',
                'message'   => $validator->errors()->first(),
            ] , 422 );
        }

        $clientId     = auth('client')->user()->id;
        $isSubscribed = Subscribe::where('client_id', $clientId)
                        ->where('course_id', $request->course_id)
                        ->exists();

        if (!$isSubscribed) {
            return response()->json([
                'status'  => 'failed',
                'message' => __('lang.not_subscribed_to_course')
            ], 403);
        }


            // Update or create review
        $data = CourseReview::updateOrCreate(
            [
                'course_id'   => $request->course_id,
                'client_id'  => $clientId
            ],
            [
                'rating'      => $request->rating,
                'review'      => $request->review
            ]
        );

        $averageRate =  CourseReview::where('course_id', $request->course_id)->avg('rating');
        $reviewCount =  CourseReview::where('course_id', $request->course_id)->count();
        // Update in Course
        $course     = Course::find($request->course_id);
        $course->average_rate   = round($averageRate);
        $course->count          = $reviewCount;
        $course->save();

        return response()->json([
            'staus'     => 'success',
            'data'      => $data ,
            'Message'   => __('lang.review-added')
        ] , 200 );
    }

     // Filter courses by rating
     public function filterByRating(Request $request)
     {
        $rules = [
            'rating'             => 'sometimes|in:1,2,3,4,5',
            'user_ids'           => 'nullable|array',
            'user_ids.*'         => 'exists:users,id',
            'min_price'          => 'nullable|numeric|min:0',
            'max_price'          => 'nullable|numeric|min:0',
            'category_ids'       => 'nullable|array',
            'category_ids.*'     => 'exists:categories,id',
            'type'               => 'nullable|in:onLine,ofLine,Zoom',
            'type_lnguage'       => 'nullable|in:English,Arabic',
            'name'               => 'nullable|string',
            'keywords'           => 'nullable|string', // إضافة شرط للكلمات الرئيسية
        ];

        $messages = [
            'rating.required'       => __('lang.rating-required'),
            'rating.in'             => __('lang.rating-in'),
            'user_ids.array'        => __('lang.user_ids-array'),
            'user_ids.*.exists'     => __('lang.user_id-exists'),
            'min_price.numeric'     => __('lang.min_price-numeric'),
            'min_price.min'         => __('lang.min_price-min'),
            'max_price.numeric'     => __('lang.max_price-numeric'),
            'max_price.min'         => __('lang.max_price-min'),
            'category_ids.array'    => __('lang.category_ids-array'),
            'category_ids.*.exists' => __('lang.category_id-exists'),
            'type.in'               => __('lang.type-in'),
            'type_lnguage.in'       => __('lang.type_lnguage-in'),
            'name.string'           => __('lang.name-string'),
            'keywords.string'       => __('lang.keywords-string'), // رسالة الخطأ للكلمات الرئيسية
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $query = Course::query();

        // فلترة بناءً على التقييم
        $query->when($request->filled('rating'), function ($q) use ($request) {
            return $q->where('average_rate', $request->input('rating'));
        });

        // فلترة بناءً على معرفات المستخدمين
        $query->when($request->filled('client_ids'), function ($q) use ($request) {
            return $q->whereIn('client_id', $request->input('client_ids'));
        });

        // فلترة بناءً على السعر
        $query->when($request->filled('min_price') && $request->filled('max_price'), function ($q) use ($request) {
            return $q->whereBetween('after_price', [$request->input('min_price'), $request->input('max_price')]);
        });

        // فلترة بناءً على معرفات الفئات
        $query->when($request->filled('category_ids'), function ($q) use ($request) {
            return $q->whereIn('category_id', $request->input('category_ids'));
        });

        // فلترة بناءً على نوع الكورس (online/onsite)
        $query->when($request->filled('type'), function ($q) use ($request) {
            return $q->where('type', $request->input('type'));
        });

        // فلترة بناءً على لغة الكورس (English/Arabic)
        $query->when($request->filled('type_language'), function ($q) use ($request) {
            return $q->where('type_language', $request->input('type_language'));
        });

        // فلترة بناءً على الاسم مع دعم الترجمة
        $query->when($request->filled('title'), function ($q) use ($request) {
            return $q->whereHas('translations', function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->input('title') . '%');
            });
        });

       // فلترة بناءً على الكلمات الرئيسية
        // $query->when($request->filled('keywords'), function ($q) use ($request) {
        //     return $q->whereHas('keywords.translations', function ($query) use ($request) {
        //         $query->where('keyword', 'like', '%' . $request->input('keywords') . '%');
        //     });
        // });

        // جلب النتائج مع التصفح
        $courses = $query->paginate(10);

        return response()->json([
            'status'  => 'success',
            'courses' => $courses
        ], 200);
    }


    public function  coursesByCategory( Request $request )
    {
        $rules =  [
            'category_id' => 'required|exists:categories,id' ,
        ];

        $messages = [
            'category_id.required'    => __('lang.category_id.required'),
            'category_id.exists'      => __('lang.category_id-exists'),
        ];

        // إجراء التحقق
        $validator = Validator::make($request->all(), $rules, $messages);

        // التحقق من الفشل
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // // جلب البيانات الأساسية مع العد
        $query = Course::with('category')
                        ->withCount('lessons')->where('category_id' , $request->category_id);

        // جلب الكورسات الجديدة
        $newCourses = (clone $query)
            ->orderBy('created_at', 'desc')
            ->get();

        // جلب الكورسات الأكثر شعبية
        $mostPopular = (clone $query)
            ->orderBy('average_rate', 'desc')
            ->get();

            return response()->json([
                'status'                => 'success',
                'new-courses'           => $newCourses ,
                'mostPopular-courses'   => $mostPopular ,
            ], 200 );
    }

    // public function courseByIdSubscribe(Request $request)
    // {
    //     $rules = [
    //         'course_id'             => 'required|exists:courses,id',
    //     ];

    //     $messages = [
    //         'course_id.required'    => __('lang.course_id-required'),
    //         'course_id.exists'      => __('lang.course_id-exists'),
    //     ];

    //     $validator = Validator::make($request->all(), $rules, $messages);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status'     => 'failed',
    //             'message'    => $validator->errors()->first(),
    //         ], 422);
    //     }

    //     $client        = auth('client')->user();
    //     $isSubscribed   = $client->courses()->where('courses.id', $request->course_id)->exists();

    //     if (!$isSubscribed) {
    //         return response()->json([
    //             'status'        => 'failed',
    //             'message'       => __('lang.not_subscribed'),
    //         ], 403);
    //     }

    //     // جلب الدورة والمحاضرات بما في ذلك حالة `completed`
    //     $course = Course::with(['lessons.lectures' => function($query) {
    //                     $query->with('clients');
    //         },])
    //         ->where('id', $request->course_id)
    //         ->first();

    //     return response()->json([
    //         'status' => 'success',
    //         'course' => $course
    //     ], 200);
    // }

    public function courseByIdSubscribe(Request $request)
{
    $rules = [
        'course_id' => 'required|exists:courses,id',
    ];

    $messages = [
        'course_id.required' => __('lang.course_id-required'),
        'course_id.exists' => __('lang.course_id-exists'),
    ];

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'failed',
            'message' => $validator->errors()->first(),
        ], 422);
    }

    $client = auth('client')->user();
    $isSubscribed = $client->courses()->where('courses.id', $request->course_id)->exists();

    if (!$isSubscribed) {
        return response()->json([
            'status' => 'failed',
            'message' => __('lang.not_subscribed'),
        ], 403);
    }

    // جلب الدورة والمحاضرات مع العملاء الذين اشتركوا في الدورة
    $course = Course::with([
        'lessons.lectures' => function ($query) {
            $query->with('clients');
        },
        'clients'  // إضافة علاقة clients هنا لجلب العملاء الذين اشتركوا في الدورة
    ])
    ->where('id', $request->course_id)
    ->first();

    return response()->json([
        'status' => 'success',
        'course' => $course
    ], 200);
}


}
