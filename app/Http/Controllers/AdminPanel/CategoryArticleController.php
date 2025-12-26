<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\CategoryArticle;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateCategoryArticleRequest;
use App\Http\Requests\AdminPanel\UpdateCategoryArticleRequest;

class CategoryArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view CategoryArticle')->only('index');
        $this->middleware('permission:create CategoryArticle')->only('create', 'store');
        $this->middleware('permission:update CategoryArticle')->only('edit', 'update');
        $this->middleware('permission:delete CategoryArticle')->only('destroy');
    }

    public function index(Request $request)
    {
        $categoryArticles = CategoryArticle::all();
        return view('AdminPanel.category_articles.index' , get_defined_vars() );
    }

    public function create()
    {
        return view('AdminPanel.category_articles.create');
    }

    public function store(CreateCategoryArticleRequest $request)
    {
        $categoryArticle = CategoryArticle::create($request->validated());
        return redirect(route('category-articles.index'))->with('create', __('lang.created'));
    }

    public function edit(CategoryArticle $categoryArticle)
    {
        // $categoryArticles = CategoryArticle::all();
        return view('AdminPanel.category_articles.edit' , get_defined_vars() );
    }

    public function update( UpdateCategoryArticleRequest $request, CategoryArticle $categoryArticle)
    {
        $categoryArticle->update($request->validated());
        return redirect(route('category-articles.index'))->with('update', __('lang.updated'));
    }

    public function destroy(CategoryArticle $categoryArticle)
    {
        $categoryArticle->delete();
        return redirect(route('category-articles.index'))->with('delete', __('lang.deleted'));
    }
}
