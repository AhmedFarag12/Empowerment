<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Intro;
use Illuminate\Http\Request;

class IntrosController extends Controller
{
    public function index()
    {
        $intros = Intro::all();
        return response()->json([
            'status'     => 'success',
            'data'      => $intros ,
        ] , 200 );

    }

    public function show($id)
    {
        $intro = Intro::find($id);

        if(!$intro){
            return response()->json([
                'status'     => 'failed',
                'message'      => 'not found' ,
            ]);
        }

        return response()->json([
            'status'     => 'success',
            'data'      => $intro ,
        ]);

    }
}
