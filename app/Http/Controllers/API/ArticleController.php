<?php

namespace App\Http\Controllers\API;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Models\CategoryArticle;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::paginate(10);
        return response()->json([
            'status' => 'success',
            'data' => $articles,
        ]);
    }

    public function show($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return response()->json([
                'status' => 'failed',
                'message' => 'not found',
            ]);
        }
        return response()->json([
            'status' => 'success',
            'data' => $article,
        ]);
    }


    public function categoryArticles()
    {
        $categoriesArticles = CategoryArticle::paginate(10);
        return response()->json([
            'status' => 'success',
            'data'   => $categoriesArticles,
        ], 200);
    }
    public function articleByCategoryId(Request $request)
    {
        $rules = [
            'category_id'                   => 'required|exists:category_articles,id',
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

        $categoryQuery = CategoryArticle::with(['articles' => function ($query) use ($request) {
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

    public function articleById(Request $request)
    {
        $rules = [
            'article_id'            => 'required|exists:articles,id',
        ];

        $messages = [
            'article_id.required'   => __('lang.article_id-required'),
            'article_id.exists'     => __('lang.article_id-exists'),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status'    => 'failed',
                'message'   => $validator->errors()->first(),
            ], 422);
        }

        $article = Article::with('categoryArticle')->find($request->article_id);

        if (!$article) {
            return response()->json([
                'status'        => 'failed',
                'message'       => __('lang.article_not_found'),
            ], 404);
        }

        return response()->json([
            'status'        => 'success',
            'article'       => $article,
        ], 200);
    }
}
