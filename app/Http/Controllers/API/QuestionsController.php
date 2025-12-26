<?php

namespace App\Http\Controllers\API;

use App\Models\Question;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class QuestionsController extends Controller
{
    public function index(Request $request)
    {
        $questions = Question::paginate(5);
        return response()->json([
            'questions' => $questions
        ]);
    }

    public function show($id)
    {
        $question = Question::findOrFail($id);
        return response()->json([
            'question' => $question
        ]);
    }
}
