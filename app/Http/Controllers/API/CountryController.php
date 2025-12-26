<?php

namespace App\Http\Controllers\API;

use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::with('cities')->get();
        return response()->json([
            'status'        => 'success',
            'countries'       => $countries,
        ], 200);
    }

    public function show($id)
    {
        $country = Country::find($id);
        if(!$country){
            return response()->json([
                'status'     => 'failed',
                'message'      => 'not found' ,
            ]);
        }
        return response()->json([
            'status'        => 'success',
            'country'       => $country,
        ], 200);
    }


}
