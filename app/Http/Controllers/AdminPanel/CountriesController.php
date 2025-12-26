<?php

namespace App\Http\Controllers\AdminPanel;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateCountryRequest;
use App\Http\Requests\AdminPanel\UpdateCountryRequest;

class CountriesController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view countries')->only('index');
        $this->middleware('permission:create countries')->only('create', 'store');
        $this->middleware('permission:update countries')->only('edit', 'update');
        $this->middleware('permission:delete countries')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::all();
        return view('AdminPanel.countries.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('AdminPanel.countries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCountryRequest $request)
    {
        $country = Country::create($request->validated());
        return redirect()->route('countries.index')->with('success', __('lang.created'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country)
    {
        return view('AdminPanel.countries.edit', get_defined_vars());

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCountryRequest $request, Country $country)
    {
        $country->update($request->validated());
        return redirect()->route('countries.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        $country->delete();
        return redirect()->route('countries.index')->with('success', __('lang.deleted'));

    }
}
