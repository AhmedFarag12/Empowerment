<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Page $page)
    {
        return response()->json([
            'status' => 'success',
            'data' => $page,
        ], 200);
    }

    public function index()
    {
        $pages = Page::all();
        return response()->json([
            'status' => 'success',
            'data' => $pages,
        ], 200);
    }
}
