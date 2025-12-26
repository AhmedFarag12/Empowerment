<?php

namespace App\Http\Controllers\API;

use App\Models\Fact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FactsController extends Controller
{
    public function index()
    {
        $facts = Fact::all();
        return response()->json([
            'status'        => 'success',
            'countries'       => $facts,
        ], 200);

}

public function show($id)
{
    $fact = Fact::find($id);
    if(!$fact){
        return response()->json([
            'status'     => 'failed',
            'message'      => 'not found' ,
        ]);
    }
    return response()->json([
        'status' => 'success',
        'fact' => $fact,
    ], 200);
}
}
