<?php

namespace App\Http\Controllers\API;

use App\Models\Offer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OffersController extends Controller
{
    public function index()
    {
        $offers = Offer::paginate(10);
        return response()->json([
            'status' => 'success',
            'data' => $offers
        ]);
    }

    public function show($id)
    {
        $offer = Offer::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $offer
        ]);
    }
}
