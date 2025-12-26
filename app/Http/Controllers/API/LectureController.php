<?php

namespace App\Http\Controllers\API;

use App\Models\Lecture;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LectureController extends Controller
{

    public function getLecturesByCourseId($courseId)
    {
        // Fetch lectures based on course ID
        $lectures = Lecture::where('course_id', $courseId)->get();

        // Check if lectures exist
        if ($lectures->isEmpty()) {
            return response()->json([
                'message' => 'No lectures found for this course.',
                'data' => []
            ], 404);
        }

        // Return success response with lectures
        return response()->json([
            'message' => 'Lectures retrieved successfully.',
            'data' => $lectures
        ], 200);
    }
}
