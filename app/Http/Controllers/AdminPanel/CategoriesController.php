<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateCategoryRequest;
use App\Http\Requests\AdminPanel\updateCategoryRequest;

class CategoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view categories')->only('index');
        $this->middleware('permission:create categories')->only('create', 'store');
        $this->middleware('permission:update categories')->only('edit', 'update');
        $this->middleware('permission:delete categories')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('AdminPanel.categories.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('AdminPanel.categories.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return redirect()->route('categories.index')->with('success', __('lang.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $category = Category::findOrFail($id);
        return view('AdminPanel.categories.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return redirect()->route('categories.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(  Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', __('lang.deleted'));
    }
}
