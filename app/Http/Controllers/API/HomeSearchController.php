<?php

namespace App\Http\Controllers\API;

use App\Models\Course;
use App\Models\Article;
use App\Models\Research;
use App\Models\Consultation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeSearchController extends Controller
{
    public function search(Request $request)
    {
        $query   = $request->input('query');

        // Search courses
        $courses = Course::whereTranslationLike('title', '%' . $query . '%')
            ->orWhereTranslationLike('description', '%' . $query . '%')
            ->limit(5)
            ->get();


        $researches = Research::whereTranslationLike('title', '%' . $query . '%')
            ->orWhereTranslationLike('description', '%' . $query . '%')
            ->limit(5)
            ->get();

        $articles = Article::whereTranslationLike('title', '%' . $query . '%')
            ->orWhereTranslationLike('description', '%' . $query . '%')
            ->limit(5)
            ->get();

        $consultations = Consultation::whereTranslationLike('title', '%' . $query . '%')
            ->orWhereTranslationLike('description', '%' . $query . '%')
            ->limit(5)
            ->get();
        return response()->json([
            'status'    => "success",
            'courses'   =>  $courses->isEmpty() ? __('lang.no_courses_found') : $courses,
            'researches' => $researches->isEmpty() ? __('lang.no_researches_found')  : $researches,
            'articles'  =>  $articles->isEmpty() ? __('lang.no_articles_found')  : $articles,
            'consultations'  =>  $consultations->isEmpty() ? __('lang.no_consultations_found')  : $consultations,
        ], 200);
    }
}
