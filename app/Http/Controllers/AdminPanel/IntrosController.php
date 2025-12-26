<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateIntroRequest;
use App\Http\Requests\AdminPanel\UpdateIntroRequest;
use App\Models\Intro;
use Illuminate\Http\Request;

class IntrosController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view intros')->only('index');
        $this->middleware('permission:create intros')->only('create', 'store');
        $this->middleware('permission:update intros')->only('edit', 'update');
        $this->middleware('permission:delete intros')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $intros = Intro::all();
        return view('AdminPanel.intros.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('AdminPanel.intros.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateIntroRequest $request)
    {

        $intro = Intro::create($request->validated());
        return redirect()->route('intros.index')->with('success', __('lang.created'));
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
        $intro = Intro::findOrFail($id); // Assuming you're editing a course
        return view('AdminPanel.intros.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIntroRequest $request, Intro $intro)
    {
        $intro->update($request->validated());
        return redirect()->route('intros.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Intro $intro)
    {
        $intro->delete();
        return redirect()->route('intros.index')->with('success', __('lang.deleted'));
    }
}
