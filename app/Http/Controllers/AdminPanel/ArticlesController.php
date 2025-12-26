<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Models\CategoryArticle;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateArticleRequest;
use App\Http\Requests\AdminPanel\UpdateArticleRequest;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\Keyword;

class ArticlesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view articles')->only('index');
        $this->middleware('permission:create articles')->only('create', 'store');
        $this->middleware('permission:update articles')->only('edit', 'update');
        $this->middleware('permission:delete articles')->only('destroy');
    }
   /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::all();
        return view('AdminPanel.articles.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoryArticle = CategoryArticle::all();
        return view('AdminPanel.articles.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateArticleRequest $request)
    {
        $article = Article::create($request->validated());

           // تحديث الكلمات الرئيسية
            if ($request->has('keywords')) {
                foreach ($request->keywords as $index => $keyword) {
                    $keyWord = new KeyWord();
                    $keyWord->article_id = $article->id;
                    foreach (LaravelLocalization::getSupportedLocales() as $locale => $language) {
                        $keyWord->translateOrNew($locale)->keyword = $keyword[$locale];
                    }
                    $keyWord->save();
                }
            }
        return redirect()->route('articles.index')->with('success', __('lang.created'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $categoryArticle = CategoryArticle::all();
        $articles = Article::all();
        return view('AdminPanel.articles.edit', get_defined_vars());

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request , Article $article)
    {
        $article->update($request->validated());

          // تحديث الكلمات الرئيسية
          if ($request->has('keywords')) {
            $article->keywords()->delete(); // حذف الكلمات القديمة

            foreach ($request->keywords as $index => $keyword) {
                $keyWord = new KeyWord();
                $keyWord->article_id = $article->id;

                foreach (LaravelLocalization::getSupportedLocales() as $locale => $language) {
                    $keyWord->translateOrNew($locale)->keyWord = $keyword[$locale];
                }
                $keyWord->save();
            }
        }
        return redirect()->route('articles.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('articles.index')->with('success', __('lang.deleted'));

    }
}
