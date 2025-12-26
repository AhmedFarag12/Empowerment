<?php

namespace App\Http\Controllers\API;

use App\Models\Subscribe;
use App\Models\Consultation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CategoryConsultation;
use App\Models\ConsultationReview;
use Illuminate\Support\Facades\Validator;

class ConsultationController extends Controller
{
    // public function index(Request $request)
    // {
    //     $rules = [
    //         'category_id' => 'nullable|exists:category_consultations,id',
    //     ];

    //     $validator = Validator::make($request->all(), $rules);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status'  => 'failed',
    //             'message' => $validator->errors()->first(),
    //         ], 422);
    //     }

    //     $query = Consultation::query();

    //     if ($request->has('category_id')) {
    //         $query->where('category_consultation_id', $request->category_id);
    //     }

    //     $consultations = $query->paginate(10);

    //     return response()->json([
    //         'status' => 'success',
    //         'data' => $consultations
    //     ]);
    // }

    public function index(Request $request)
    {
        $rules = [
            'category_id' => 'nullable|exists:category_consultations,id',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $query = Consultation::query();

        if ($request->has('category_id')) {
            $query->where('category_consultation_id', $request->category_id);
        }

        $consultations = $query->with(['dates.timeSlots'])->paginate(10);


        return $consultations;

        return response()->json([
            'status' => 'success',
            'data'   => $consultations
        ]);
    }

    public function show($id)
    {
        $consultation = Consultation::with(['dates.timeSlots'])->find($id);

        if (!$consultation) {
            return response()->json([
                'status' => 'failed',
                'message' => __('Consultation not found')
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $consultation
        ]);
    }

    public function categoriesConsultations()
    {
        $categoriesConsultations = CategoryConsultation::paginate(10);
        return response()->json([
            'status' => 'success',
            'data'   => $categoriesConsultations,
        ], 200);
    }


    public function consultationsByCategory(Request $request)
    {
        $rules = [
            'category_id' => 'required|exists:category_consultations,id',
        ];

        $messages = [
            'category_id.required' => __('lang.category_id.required'),
            'category_id.exists'   => __('lang.category_id.exists'),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $query = Consultation::with('categoryConsultation')
            ->where('category_consultation_id', $request->category_id);

        $newConsultations = (clone $query)
            ->orderBy('created_at', 'desc')
            ->get();

        // $mostPopularConsultations = (clone $query)
        //     ->orderBy('average_rate', 'desc')
        //     ->get();

        return response()->json([
            'status'                  => 'success',
            'new-consultations'       => $newConsultations,
            // 'mostPopular-consultations' => $mostPopularConsultations,
        ], 200);
    }


    public function createReview( Request $request )
    {
        $rules = [
            'consultation_id'         => 'required|exists:consultations,id',
            'rating'            => 'required|in:1,2,3,4,5',
            'review'            => 'required'
        ];

        $messages = [
            'consultation_id.required'        => __('lang.consultation_id-required') ,
            'consultation_id.exists'          => __('lang.consultation_id-exists'),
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
                        ->where('consultation_id', $request->consultation_id)
                        ->exists();

        if (!$isSubscribed) {
            return response()->json([
                'status'  => 'failed',
                'message' => __('lang.not_subscribed_to_consultation')
            ], 403);
        }


        $data = ConsultationReview::updateOrCreate(
            [
                'consultation_id'   => $request->consultation_id,
                'client_id'  => $clientId
            ],
            [
                'rating'      => $request->rating,
                'review'      => $request->review
            ]
        );

        $averageRate =  ConsultationReview::where('consultation_id', $request->consultation_id)->avg('rating');
        $reviewCount =  ConsultationReview::where('consultation_id', $request->consultation_id)->count();
        // Update in research
        $research     = Consultation::find($request->consultation_id);
        $research->rate   = round($averageRate);
        $research->count_rating          = $reviewCount;
        $research->save();

        return response()->json([
            'staus'     => 'success',
            'data'      => $data ,
            'Message'   => __('lang.review-added')
        ] , 200 );
    }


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

       $query = Consultation::query();

       // فلترة بناءً على التقييم
       $query->when($request->filled('rating'), function ($q) use ($request) {
           return $q->where('rate', $request->input('rating'));
       });

       // فلترة بناءً على معرفات المستخدمين
       $query->when($request->filled('client_ids'), function ($q) use ($request) {
           return $q->whereIn('client_id', $request->input('client_ids'));
       });

    // Filter by price range
    if ($request->filled('min_price') || $request->filled('max_price')) {
        $minPrice = $request->input('min_price', 0);
        $maxPrice = $request->input('max_price', INF);
        $query->whereBetween('price', [$minPrice, $maxPrice]);
    }
      // Filter by category
      if ($request->filled('category_ids')) {
        $query->whereIn('category_research_id', $request->input('category_ids'));
    }


       // فلترة بناءً على الاسم مع دعم الترجمة
       $query->when($request->filled('title'), function ($q) use ($request) {
           return $q->whereHas('translations', function ($query) use ($request) {
               $query->where('title', 'like', '%' . $request->input('title') . '%');
           });
       });

    //   // فلترة بناءً على الكلمات الرئيسية
    //   $query->when($request->filled('keywords'), function ($q) use ($request) {
    //     return $q->whereHas('keywords.translations', function ($query) use ($request) {
    //         $query->where('keyword', 'like', '%' . $request->input('keywords') . '%');
    //     });
    //    });

       // جلب النتائج مع التصفح
       $courses = $query->paginate(10);

       return response()->json([
           'status'  => 'success',
           'courses' => $courses
       ], 200);
   }


   public function consultationByIdSubscribe(Request $request)
   {
       $rules = [
           'consultation_id' => 'required|exists:consultations,id',
       ];

       $messages = [
           'consultation_id.required' => __('lang.consultation_id-required'),
           'consultation_id.exists' => __('lang.consultation_id-exists'),
       ];

       $validator = Validator::make($request->all(), $rules, $messages);

       if ($validator->fails()) {
           return response()->json([
               'status' => 'failed',
               'message' => $validator->errors()->first(),
           ], 422);
       }

       $client = auth('client')->user();
       $isSubscribed = $client->consultations()->where('consultations.id', $request->consultation_id)->exists();

       if (!$isSubscribed) {
           return response()->json([
               'status' => 'failed',
               'message' => __('lang.not_subscribed'),
           ], 403);
       }

       $consultation = Consultation::with([
           'clients'
       ])
       ->where('id', $request->consultation_id)
       ->first();

       return response()->json([
           'status' => 'success',
           'consultation' => $consultation
       ], 200);
   }

}
