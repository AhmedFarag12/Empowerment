<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Research;
use App\Models\CategoryResearch;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateResearchRequest;
use App\Http\Requests\AdminPanel\UpdateResearchRequest;

class ResearchesController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view Reserches')->only('index');
        $this->middleware('permission:create Reserches')->only('create', 'store');
        $this->middleware('permission:update Reserches')->only('edit', 'update');
        $this->middleware('permission:delete Reserches')->only('destroy');
    }
   /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $researches = Research::all();
        return view('AdminPanel.researches.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoryResearch = CategoryResearch::all();
        return view('AdminPanel.researches.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateResearchRequest $request)
    {
        $Research = Research::create($request->validated());
        return redirect()->route('researches.index')->with('success', __('lang.created'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Research $research)
    {
        $categoryResearch = CategoryResearch::all();
        return view('AdminPanel.researches.edit', compact('research', 'categoryResearch'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateResearchRequest $request , Research $research)
    {
        $research->update($request->validated());
        return redirect()->route('researches.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Research $Research)
    {
        $Research->delete();
        return redirect()->route('researches.index')->with('success', __('lang.deleted'));

    }
}
