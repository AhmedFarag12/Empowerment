<?php

namespace App\Http\Controllers\API;

use App\Models\Intro;
use App\Models\Client;
use App\Models\Course;
use App\Models\Article;
use App\Models\Package;
use App\Models\Section;
use App\Models\Question;
use App\Models\Research;
use App\Models\Consultation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function homePage()
    {
        // جلب البيانات الأساسية مع العد
        $baseQuery = Course::with('category')
        ->withCount('lessons')->limit(10);

        // جلب الكورسات الجديدة
        $newCourses = (clone $baseQuery)
            ->orderBy('created_at', 'desc')
            ->get();

        // جلب الكورسات الأكثر شعبية
        $mostPopular = (clone $baseQuery)
            ->orderBy('average_rate', 'desc')
            ->get();

        $intro          = Intro::get();
        $questions      = Question::limit(5)->get();
        $section = Section::first();

        $packages       = Package::withCount('courses')->limit(10)->get();
        $consultations = Consultation::limit(10)->get();
        $researches = Research::limit(10)->get();
        $articles = Article::orderBy('created_at', 'desc')->limit(10)->get();
        $countCourse        = Course::count();
        $countResearch      = Research::count();
        $countConsultation  = Consultation::count();
        return response()->json([
            'status'                => 'success',
            'intro'                 => $intro,
            'new-courses'           => $newCourses,
            'mostPopular-courses'   => $mostPopular,
            'packages'              => $packages,
            'consultations'         => $consultations,
            'researches'            => $researches,
            'articles'              => $articles,
            'questions'             => $questions,
            'section'               => $section,
            'countCourse'           => $countCourse,
            'countResearch'         => $countResearch,
            'countConsultation'     => $countConsultation,
        ], 200 );
    }

}
