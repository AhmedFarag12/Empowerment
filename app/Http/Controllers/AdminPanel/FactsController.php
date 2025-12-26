<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Fact;
use Illuminate\Http\Request;
use GuzzleHttp\Promise\Create;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateFactRequest;
use App\Http\Requests\AdminPanel\UpdateFactRequest;

class FactsController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view facts')->only('index');
        $this->middleware('permission:create facts')->only('create', 'store');
        $this->middleware('permission:update facts')->only('edit', 'update');
        $this->middleware('permission:delete facts')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facts = Fact::all();
        return view('AdminPanel.facts.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('AdminPanel.facts.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateFactRequest $request)
    {

        $fact = Fact::create($request->validated());
        return redirect()->route('facts.index')->with('success', __('lang.created'));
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
        $fact = Fact::findOrFail($id);
        return view('AdminPanel.facts.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFactRequest $request, Fact $fact)
    {
        $fact->update($request->validated());
        return redirect()->route('facts.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fact $fact)
    {
        $fact->delete();
        return redirect()->route('facts.index')->with('success', __('lang.deleted'));
    }
}
