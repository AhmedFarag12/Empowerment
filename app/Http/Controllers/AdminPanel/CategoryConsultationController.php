<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CategoryConsultation;
use App\Http\Requests\AdminPanel\CreateCategoryConsultationRequest;
use App\Http\Requests\AdminPanel\UpdateCategoryConsultationRequest;
use App\Http\Requests\AdminPanel\UpdateConsultationRequest;

class CategoryConsultationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view  CategoryConsultations')->only('index');
        $this->middleware('permission:create CategoryConsultations')->only('create', 'store');
        $this->middleware('permission:update CategoryConsultations')->only('edit', 'update');
        $this->middleware('permission:delete CategoryConsultations')->only('destroy');
    }

    public function index(Request $request)
    {
        $categoryConsultations = CategoryConsultation::all();
        return view('AdminPanel.category_consultations.index' , get_defined_vars() );
    }
    public function create()
    {
        return view('AdminPanel.category_consultations.create');
    }

    public function store(CreateCategoryConsultationRequest $request)
    {
        $categoryConsultation = CategoryConsultation::create($request->validated());
        return redirect(route('category_consultations.index'))->with('create', __('lang.created'));
    }
    public function edit(CategoryConsultation $categoryConsultation)
    {

        return view('AdminPanel.category_consultations.edit' , get_defined_vars() );
    }



      public function update( UpdateCategoryConsultationRequest $request, CategoryConsultation $categoryConsultation)
    {
        $categoryConsultation->update($request->validated());
        return redirect(route('category_consultations.index'))->with('update', __('lang.updated'));
    }

    public function destroy(CategoryConsultation $categoryConsultation)
    {
        $categoryConsultation->delete();
        return redirect(route('category_consultations.index'))->with('delete', __('lang.deleted'));
    }

}
