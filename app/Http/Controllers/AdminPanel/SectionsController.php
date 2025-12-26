<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateSectionRequest;
use App\Http\Requests\AdminPanel\UpdateSectionRequest;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view sections')->only('index');
        $this->middleware('permission:create sections')->only('create', 'store');
        $this->middleware('permission:update sections')->only('edit', 'update');
        $this->middleware('permission:delete sections')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = Section::all();
        return view('AdminPanel.sections.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('AdminPanel.sections.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateSectionRequest $request)
    {

        $section = Section::create($request->validated());
        return redirect()->route('sections.index')->with('success', __('lang.created'));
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
        $section = Section::findOrFail($id); // Assuming you're editing a course
        return view('AdminPanel.sections.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSectionRequest $request, Section $section)
    {
        $section->update($request->validated());
        return redirect()->route('sections.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')->with('success', __('lang.deleted'));
    }
}
