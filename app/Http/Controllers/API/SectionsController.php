<?php

namespace App\Http\Controllers\API;

use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Fact;

class SectionsController extends Controller
{
    public function index()
    {
        $data= new  \stdClass();
        $data->facts=  Fact::all();
        $data->sections=  Section::all();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function show(string $id)
    {
        $section = Section::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'section' => $section
        ]);
    }
}
