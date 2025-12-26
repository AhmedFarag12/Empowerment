<?php

namespace App\Http\Controllers\API;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryArticle;
use App\Models\CategoryConsultation;
use App\Models\CategoryResearch;
use App\Models\Contact;

class SettingController extends Controller
{
    public function index()
    {
        $data= new  \stdClass();

        $data->setting=  Setting::first();
        $data->coursesCategories=  Category::all();
        $data->articlesCategories = CategoryArticle::all();
        $data->researchesCategories = CategoryResearch::all();
        $data->consultationsCategories  = CategoryConsultation::all();
        $data->contacts = Contact::first();

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);

    }
}
