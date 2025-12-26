<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateLessonRequest;
use App\Http\Requests\AdminPanel\updateLessonRequest;

class LessonsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view lessons')->only('index');
        $this->middleware('permission:create lessons')->only('create', 'store');
        $this->middleware('permission:update lessons')->only('edit', 'update');
        $this->middleware('permission:delete lessons')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lessons = Lesson::all();
        return view('AdminPanel.lessons.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::all();
        return view('AdminPanel.lessons.create' , get_defined_vars());

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateLessonRequest $request)
    {
        $courses = Course::all();
        $lesson = lesson::create($request->validated());
        return redirect()->route('lessons.index')->with('success', __('lang.created'));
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
        $courses = Course::all();
        $lesson = lesson::findOrFail($id);
        return view('AdminPanel.lessons.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateLessonRequest $request, Lesson $lesson)
    {
        $lesson->update($request->validated());
        return redirect()->route('lessons.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('lessons.index')->with('success', __('lang.deleted'));
    }
    public function getLessons($course_id)
    {
        $lessons = Lesson::where('course_id', $course_id)->get();
        return response()->json($lessons);
    }
}
