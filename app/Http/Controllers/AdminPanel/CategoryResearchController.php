<?php

namespace App\Http\Controllers\AdminPanel;

use Illuminate\Http\Request;
use App\Models\CategoryResearch;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateCategoryResearchRequest;
use App\Http\Requests\AdminPanel\UpdateCategoryResearchRequest;

class CategoryResearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view CategoryReserches')->only('index');
        $this->middleware('permission:create CategoryReserches')->only('create', 'store');
        $this->middleware('permission:update CategoryReserches')->only('edit', 'update');
        $this->middleware('permission:delete CategoryReserches')->only('destroy');
    }

    public function index(Request $request)
    {
        $categoryResearches = CategoryResearch::all();
        return view('AdminPanel.category_researches.index' , get_defined_vars() );
    }

    public function create()
    {
        return view('AdminPanel.category_researches.create');
    }

    public function store(CreateCategoryResearchRequest $request)
    {
        $categoryResearch = CategoryResearch::create($request->validated());
        return redirect(route('category-researches.index'))->with('create', __('lang.created'));
    }

    public function edit(CategoryResearch $categoryResearch)
    {
        return view('AdminPanel.category_researches.edit' , get_defined_vars() );
    }

    public function update( UpdateCategoryResearchRequest $request, CategoryResearch $categoryResearch)
    {
        $categoryResearch->update($request->validated());
        return redirect(route('category-researches.index'))->with('update', __('lang.updated'));
    }

    public function destroy(CategoryResearch $categoryResearch)
    {
        $categoryResearch->delete();
        return redirect(route('category-researches.index'))->with('delete', __('lang.deleted'));
    }
}
