<?php

namespace App\Http\Controllers\AdminPanel;
use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CityRequest;
use App\Http\Requests\AdminPanel\CreateCityRequest;
use App\Http\Requests\AdminPanel\UpdateCityRequest;

class CitiesController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view cities')->only('index');
        $this->middleware('permission:create cities')->only('create', 'store');
        $this->middleware('permission:update cities')->only('edit', 'update');
        $this->middleware('permission:delete cities')->only('destroy');
    }
   /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cities = City::with('country')->get();
        return view('AdminPanel.cities.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::all();
        return view('AdminPanel.cities.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCityRequest $request)
    {
        $city = City::create($request->validated());
        return redirect()->route('cities.index')->with('success', __('lang.created'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city)
    {
        $countries = Country::all();
        return view('AdminPanel.cities.edit', get_defined_vars());

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCityRequest $request , City $city)
    {
        $city->update($request->validated());
        return redirect()->route('cities.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();
        return redirect()->route('cities.index')->with('success', __('lang.deleted'));

    }
}
