<?php

namespace App\Http\Controllers\API;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('country')->get();
        return response()->json([
            'status'        => 'success',
            'cities'       => $cities,
        ], 200);
    }

    public function show($id)
    {
        $city = Country::find($id);

        if(!$city){
            return response()->json([
                'status'     => 'failed',
                'message'      => 'not found' ,
            ]);
        }
        return response()->json([
            'status'        => 'success',
            'city'       => $city,
        ], 200);
    }
}
