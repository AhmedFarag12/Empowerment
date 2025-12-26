<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateCourseRequest;
use App\Http\Requests\AdminPanel\updateCourseRequest;
use App\Models\Keyword;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class CoursesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view courses')->only('index');
        $this->middleware('permission:create courses')->only('create', 'store');
        $this->middleware('permission:update courses')->only('edit', 'update');
        $this->middleware('permission:delete courses')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();
        return view('AdminPanel.courses.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('AdminPanel.courses.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCourseRequest $request)
    {

        $categories = Category::all();
        $course = Course::create($request->validated());
        if ($request->has('keywords')) {
            foreach ($request->keywords as $index => $keyword) {
                $keyWord = new Keyword();
                $keyWord->course_id = $course->id;

                foreach (LaravelLocalization::getSupportedLocales() as $locale => $language) {
                    $keyWord->translateOrNew($locale)->keyWord = $keyword[$locale];
                }
                $keyWord->save();
            }
        }
        return redirect()->route('courses.index')->with('success', __('lang.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::findOrFail($id); // Assuming you're editing a course
        $categories = Category::all();
        return view('AdminPanel.courses.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        if ($request->has('keywords')) {
            $course->keywords()->delete();
            foreach ($request->keywords as $index => $keyword) {
                $keyWord = new KeyWord();
                $keyWord->course_id = $course->id;

                foreach (LaravelLocalization::getSupportedLocales() as $locale => $language) {
                    $keyWord->translateOrNew($locale)->keyWord = $keyword[$locale];
                }
                $keyWord->save();
            }
        }
        return redirect()->route('courses.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', __('lang.deleted'));
    }
}
