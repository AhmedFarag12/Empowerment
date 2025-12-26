<?php

namespace App\Http\Controllers\API;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(10);
        return response()->json([
            'status' => 'success',
            'data' => $categories,
        ]);
    }

    public function show($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                'status' => 'failed',
                'message' => 'not found',
            ]);
        }
        return response()->json([
            'status' => 'success',
            'data' => $category,
        ]);
    }
}
