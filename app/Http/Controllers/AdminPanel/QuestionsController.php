<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Question;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateQuestionRequest;
use App\Http\Requests\AdminPanel\UpdateQuestionRequest;

class QuestionsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view questions')->only('index');
        $this->middleware('permission:create questions')->only('create', 'store');
        $this->middleware('permission:update questions')->only('edit', 'update');
        $this->middleware('permission:delete questions')->only('destroy');
    }


    public function index(Request $request)
    {
        $questions = Question::all();
        return view('AdminPanel.questions.index', get_defined_vars());
    }

    public function create()
    {
        return view('AdminPanel.questions.create', get_defined_vars());
    }

    public function store(CreateQuestionRequest $request)
    {

        $question = Question::create($request->validated());

        return redirect()->route('questions.index')->with('success', __('lang.created'));
    }


    public function edit($id)
    {
        // Fetch the question by ID
        $question = Question::findOrFail($id);
        return view('AdminPanel.questions.edit', get_defined_vars());
    }

    public function update(UpdateQuestionRequest $request , Question $question)
    {
        $question->update($request->validated());


        return redirect()->route('questions.index')->with('success', __('lang.updated'));
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('questions.index')->with('success', __('lang.deleted'));
    }



}
