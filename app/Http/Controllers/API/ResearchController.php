<?php

namespace App\Http\Controllers\API;

use App\Models\Research;
use App\Models\Subscribe;
use Illuminate\Http\Request;
use App\Models\CategoryResearch;
use App\Http\Controllers\Controller;
use App\Models\ResearchReview;
use Illuminate\Support\Facades\Validator;

class ResearchController extends Controller
{
    public function index(Request $request)
    {
        $rules = [
            'category_id' => 'nullable|exists:category_researches,id',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $query = Research::query();

        if ($request->has('category_id')) {
            $query->where('category_research_id', $request->category_id);
        }

        $researches = $query->paginate(10);

        return response()->json([
            'status' => 'success',
            'data'   => $researches,
        ]);
    }

    public function show($id){

        $research = Research::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $research,
        ]);
    }

    public function categoriesResearches()
    {
        $categoriesResearches = CategoryResearch::paginate(10);
        return response()->json([
            'status' => 'success',
            'data'   => $categoriesResearches,
        ], 200);
    }
    public function researchByCategoryId(Request $request)
    {
        $rules = [
            'category_id'                   => 'required|exists:category_researches,id',
            'title'                         => 'nullable|string'
        ];

        $messages = [
            'category_id.required'          => __('lang.category_id-required'),
            'category_id.exists'            => __('lang.category_id-exists'),
            'title.string'                  => __('lang.title-string')
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status'    => 'failed',
                'message'   => $validator->errors()->first(),
            ], 422);
        }

        $categoryQuery = CategoryResearch::with(['researches' => function ($query) use ($request) {
            if ($request->has('title') && $request->title != '') {
                $query->whereHas('translations', function ($subQuery) use ($request) {
                    $subQuery->where('title', 'like', '%' . $request->title . '%');
                });
            }
        }])->where('id', $request->category_id);

        $category = $categoryQuery->get();

        return response()->json([
            'status' => 'success',
            'data'   => $category,
        ], 200);
    }

    public function researchById(Request $request)
    {
        $rules = [
            'research_id'            => 'required|exists:researches,id',
        ];

        $messages = [
            'research_id.required'   => __('lang.research_id-required'),
            'research_id.exists'     => __('lang.research_id-exists'),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status'    => 'failed',
                'message'   => $validator->errors()->first(),
            ], 422);
        }

        $research = Research::with(['clients', 'CategoryResearch'])->find($request->research_id);

        if (!$research) {
            return response()->json([
                'status'        => 'failed',
                'message'       => __('lang.article_not_found'),
            ], 404);
        }

        return response()->json([
            'status'        => 'success',
            'research'       => $research,
        ], 200);
    }

    public function createReview( Request $request )
    {
        $rules = [
            'research_id'         => 'required|exists:researches,id',
            'rating'            => 'required|in:1,2,3,4,5',
            'review'            => 'required'
        ];

        $messages = [
            'research_id.required'        => __('lang.research_id-required') ,
            'research_id.exists'          => __('lang.research_id-exists'),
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
                        ->where('research_id', $request->research_id)
                        ->exists();

        if (!$isSubscribed) {
            return response()->json([
                'status'  => 'failed',
                'message' => __('lang.not_subscribed_to_research')
            ], 403);
        }


            // Update or create review
        $data = ResearchReview::updateOrCreate(
            [
                'research_id'   => $request->research_id,
                'client_id'  => $clientId
            ],
            [
                'rating'      => $request->rating,
                'review'      => $request->review
            ]
        );

        $averageRate =  researchReview::where('research_id', $request->research_id)->avg('rating');
        $reviewCount =  researchReview::where('research_id', $request->research_id)->count();
        // Update in research
        $research     = research::find($request->research_id);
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

       $query = Research::query();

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

      // فلترة بناءً على الكلمات الرئيسية
      $query->when($request->filled('keywords'), function ($q) use ($request) {
        return $q->whereHas('keywords.translations', function ($query) use ($request) {
            $query->where('keyword', 'like', '%' . $request->input('keywords') . '%');
        });
       });

       // جلب النتائج مع التصفح
       $courses = $query->paginate(10);

       return response()->json([
           'status'  => 'success',
           'courses' => $courses
       ], 200);
   }

   public function researchByIdSubscribe(Request $request)
   {
       $rules = [
           'research_id' => 'required|exists:researches,id',
       ];

       $messages = [
           'research_id.required' => __('lang.research_id-required'),
           'research_id.exists' => __('lang.research_id-exists'),
       ];

       $validator = Validator::make($request->all(), $rules, $messages);

       if ($validator->fails()) {
           return response()->json([
               'status' => 'failed',
               'message' => $validator->errors()->first(),
           ], 422);
       }

       $client = auth('client')->user();
       $isSubscribed = $client->researches()->where('researches.id', $request->research_id)->exists();

       if (!$isSubscribed) {
           return response()->json([
               'status' => 'failed',
               'message' => __('lang.not_subscribed'),
           ], 403);
       }

       $research = Research::with([
           'clients'
       ])
       ->where('id', $request->research_id)
       ->first();

       return response()->json([
           'status' => 'success',
           'research' => $research
       ], 200);
   }

}
