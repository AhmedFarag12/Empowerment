<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Lecture;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateLectureRequest;
use App\Http\Requests\AdminPanel\UpdateLectureRequest;
use App\Services\ZoomService;

class LecturesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view lectures')->only('index');
        $this->middleware('permission:create lectures')->only('create', 'store');
        $this->middleware('permission:update lectures')->only('edit', 'update');
        $this->middleware('permission:delete lectures')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lectures =  Lecture::with('course')->orderBy('created_at', 'desc')->get();// يمكنك تعديل الاستعلام لإضافة تصفية أو ترتيب حسب الحاجة
        return view('AdminPanel.lectures.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $courses = Course::all();
        // $lessons = Lesson::all();

        if (auth()->user()->hasRole('admin')) {
            $courses = Course::where('user_id', auth()->user()->id)
                            ->whereIn('type', ['onLine', 'Zoom'])
                            ->get();
        } else {
            $courses = Course::whereIn('type', ['onLine', 'Zoom'])->get();
        }
        $lessons = Lesson::whereIn('course_id', $courses->pluck('id'))->get();
        return view('AdminPanel.lectures.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateLectureRequest $request , ZoomService $zoomService)
    {
        // $lecture = Lecture::create($request->validated());
        // return redirect()->route('lectures.index')->with('success', __('lang.created'));

        $input = $request->validated();
        // return $request->document;

        // إنشاء المحاضرة في قاعدة البيانات
        $lecture = Lecture::create($input);

        // إذا كانت المحاضرة من نوع Zoom
        if ($input['type'] == 'zoom') {
            $start_time = $request->input('start_time');
            $meeting = $zoomService->createMeeting( $input['duration'] ,
                                        $input['password'] ,   $request->input('title') , $start_time );

            // تحديث الحقول الخاصة بجلسة Zoom
            $lecture->update([
                'meeting_id'    => $meeting['data']['id'],
                'admin_link'    => $meeting['data']['start_url'],
                'student_link'  => $meeting['data']['join_url'],
                'start_time'    => $start_time,
            ]);
        }

        // رفع الملفات باستخدام العلاقة documents()
        if ( $request->hasfile('document') ) {
            foreach ( $request->file('document') as $file ) {
                $lecture->documents()->create( [
                    'document' => $file
                    ]);
            }
        }
        return redirect()->route('lectures.index')->with('success', __('lang.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // يمكنك إضافة منطق لعرض تفاصيل محاضرة معينة
        $lecture = Lecture::findOrFail($id);
        return view('AdminPanel.lectures.show', compact('lecture'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // $lecture = Lecture::findOrFail($id);
        // $courses = Course::all();
        // $lessons = Lesson::all();
        // return view('AdminPanel.lectures.edit', get_defined_vars());

        $lecture = Lecture::findOrFail($id);
        if (empty($lecture)) {
            return redirect(route('lectures.index'));
        }
        if (auth()->user()->hasRole('admin')) {
            $courses = Course::where('client_id', auth()->user()->id)->get();
        } else {
            $courses = Course::all();
        }
        $lessons    = Lesson::where('course_id', $lecture->course_id)->get();
        return view('AdminPanel.lectures.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update($id, UpdateLectureRequest $request, ZoomService $zoomService)
    // {
    //     $lecture = Lecture::findOrFail($id);

    //     if (empty($lecture)) {
    //         return redirect()->route('lectures.index');
    //     }

    //     $input = $request->all();

    //     // إذا كانت المحاضرة من نوع Zoom نقوم بتحديث روابط Zoom
    //     if ($input['type'] == 'zoom') {
    //         $start_time = $request->input('start_time');
    //         $meeting = $zoomService->createMeeting($input['duration'], $input['password'], $input['title'], $start_time);

    //         // تحديث الحقول الخاصة بجلسة Zoom
    //         $input['meeting_id'] = $meeting['data']['id'];
    //         $input['admin_link'] = $meeting['data']['start_url'];
    //         $input['student_link'] = $meeting['data']['join_url'];
    //         $input['start_time'] = $start_time;
    //     }
    //     $lecture->update($input);

    //         // رفع الملفات الجديدة باستخدام العلاقة documents()
    //         if ($request->hasfile('documents')) {
    //             foreach ($request->file('documents') as $file) {
    //                 $lecture->documents()->create(['document' => $file]);
    //             }
    //         }
    //     return redirect()->route('lectures.index')->with('success', __('lang.updated'));
    // }

    public function update($id, UpdateLectureRequest $request, ZoomService $zoomService)
{
    $lecture = Lecture::findOrFail($id);

    if (empty($lecture)) {
        return redirect()->route('lectures.index');
    }

    // Validate and retrieve the input data
    $input = $request->validated();

    // If the lecture is a Zoom type, update Zoom links
    if ($input['type'] == 'zoom') {
        $start_time = $request->input('start_time');
        $meeting = $zoomService->createMeeting(
            $input['duration'],
            $input['password'],
            $request->input('title'),  // Using validated title
            $start_time
        );

        // Update Zoom-related fields
        $input['meeting_id'] = $meeting['data']['id'];
        $input['admin_link'] = $meeting['data']['start_url'];
        $input['student_link'] = $meeting['data']['join_url'];
        $input['start_time'] = $start_time;
    }

    // Update the lecture record
    $lecture->update($input);

    // Handle new documents
    if ($request->hasfile('documents')) {
        foreach ($request->file('documents') as $file) {
            $lecture->documents()->create(['document' => $file]);
        }
    }

    return redirect()->route('lectures.index')->with('success', __('Lecture updated successfully.'));
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lecture $lecture)
    {
        $lecture->delete();
        return redirect()->route('lectures.index')->with('success', __('lang.deleted'));
    }

    public function getLessons($course_id)
    {
        $lessons = Lesson::where('course_id', $course_id)->get();
        return response()->json($lessons);
    }
}
