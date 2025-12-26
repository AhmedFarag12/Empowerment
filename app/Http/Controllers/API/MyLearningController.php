<?php

namespace App\Http\Controllers\API;

use App\Models\Course;
use App\Models\Lecture;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MyLearningController extends Controller
{
    public function myLearning(Request $request)
    {
        $client = auth('client')->user(); // جلب بيانات المستخدم اللي عامل تسجيل دخول

        $query = $client->courses() // جلب الكورسات اللي الطالب مشترك فيها
                        ->where('courses.type', 'onLine') // فلترة الكورسات الأونلاين فقط
                        ->where(function($q) use ($client) { // فلترة إضافية
                            $q->whereDoesntHave('packages') // الكورسات اللي مش جزء من باكدج
                              ->orWhereExists(function ($subQuery) use ($client) {
                                  // التأكد إن الطالب اشترى الكورس بشكل فردي
                                  $subQuery->selectRaw(1)
                                           ->from('subscribes as s') // جدول الاشتراكات
                                           ->whereColumn('s.course_id', 'courses.id') // اشتراك في الكورس ده
                                           ->where('s.client_id', $client->id) // يخص الطالب الحالي
                                           ->where('s.type', 'course'); // نوع الاشتراك "كورس"
                              });
                        })
                        ->whereNotExists(function ($subQuery) use ($client) {
                            // استبعاد الكورسات اللي هي جزء من باكدج تم شراؤها بالكامل
                            $subQuery->selectRaw(1)
                                     ->from('subscribes as s') // جدول الاشتراكات
                                     ->join('course_package as cp', 's.package_id', '=', 'cp.package_id')
                                     // الربط بين الباكدج والكورسات
                                     ->whereColumn('cp.course_id', 'courses.id') // الكورس في الباكدج
                                     ->where('s.client_id', $client->id) // تخص الطالب
                                     ->where('s.type', 'package'); // نوع الاشتراك "باكدج"
                        })
                        ->withCount('lessons') // إضافة عدد الدروس لكل كورس
                        ->with('category'); // إضافة بيانات الفئة لكل كورس

        $data['mylearnings'] = $query->paginate(10); // جلب الكورسات مع تقسيم الصفحات (10 كورسات لكل صفحة)
        $ids = $query->pluck('id')->toArray(); // جلب كل الـ IDs للكورسات الحالية
        $category_ids = $query->pluck('category_id')->toArray(); // جلب الفئات المرتبطة بالكورسات

        // اقتراح كورسات جديدة بناءً على الفئات اللي الطالب مشترك فيها
        $data['suggestions'] = $ids ?
                               Course::whereNotIn('id', $ids) // استبعاد الكورسات اللي الطالب مشترك فيها
                               ->where('type', 'online') // فلترة للأونلاين فقط
                               ->whereIn('category_id', $category_ids) // فئات مشترك فيها
                               ->withCount('lessons') // إضافة عدد الدروس
                               ->with('category') // إضافة بيانات الفئة
                               ->take(4) // أخذ 4 كورسات فقط
                               ->get() : [];

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ], 200);
    }

    // دالة بتجيب تفاصيل كورس معين
    public function myLearningDetails($id)
    {
        auth('client')->user()->courses()->sync($id); // مزامنة الكورس مع المستخدم
        return response()->json([
            'status' => 'success',
            'data'   => auth('client')->user()->courses()
                                ->withCount('lessons') // عدد الدروس
                                ->findOrFail($id) // البحث عن الكورس المطلوب
                                ->load([ // جلب التفاصيل الإضافية
                                    'lessons.lectures', // المحاضرات داخل الدروس
                                    'category' // بيانات الفئة
                                ])
        ], 200 );
    }

    // دالة لبدء محاضرة
    public function startLecture($lecture_id)
    {
        $lecture = Lecture::select('id', 'lesson_id', 'duration', 'type', 'course_id', 'password', 'student_link', 'start_time', 'video')
                          ->findOrFail($lecture_id); // البحث عن المحاضرة
        $lesson = $lecture->lesson; // جلب الدرس المرتبط بالمحاضرة

        $course = auth('client')->user()->courses()->findOrFail($lesson->course_id);
        // التأكد من أن الطالب مسجل في الكورس المرتبط بالمحاضرة

        if (!$lecture->clients()->where('client_id', auth('client')->user()->id)->exists()) {
            auth('client')->user()->lectures()->attach($lecture->id);
            // تسجيل أن الطالب بدأ المحاضرة
        }

        $totalLectures = $course->lessons()->withCount('lectures')->get()->sum('lectures_count');
        // حساب إجمالي عدد المحاضرات في الكورس

        $startedLecturesCount = auth('client')->user()->lectures()
            ->whereIn('lectures.lesson_id', $course->lessons()->pluck('id'))->count();
        // حساب عدد المحاضرات اللي الطالب بدأها

        $progress = $totalLectures > 0 ? round(($startedLecturesCount / $totalLectures) * 100) : 0;
        // حساب نسبة التقدم

        return response()->json([
            'status'  => 'success',
            'data' => [
                'lecture'   => $lecture,
                'progress'  => $progress,
            ],
        ]);
    }
}
