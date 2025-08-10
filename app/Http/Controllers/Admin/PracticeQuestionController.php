<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PracticeQuestion;
use App\Models\Grade;
use App\Models\Topic;

class PracticeQuestionController extends Controller
{
    public function index()
    {
        $questions = PracticeQuestion::with(['grade', 'topic'])->latest()->paginate(10);
        return view('admin.practice-questions.index', compact('questions'));
    }

    public function create()
    {
        $grades = Grade::all();
        $topics = Topic::all();
        return view('admin.practice-questions.create', compact('grades', 'topics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'topic_id' => 'required|exists:topics,id',
            'question_text' => 'required|string',
            'options' => 'required|json',
            'correct_answer' => 'required|string',
        ]);

        PracticeQuestion::create($request->all());

        return redirect()->route('admin.practice-questions.index')->with('success', 'Practice question created successfully.');
    }

    public function edit(PracticeQuestion $practiceQuestion)
    {
        $grades = Grade::all();
        $topics = Topic::where('grade_id', $practiceQuestion->grade_id)->get();

        return view('admin.practice-questions.edit', compact('practiceQuestion', 'grades', 'topics'));
    }

    public function update(Request $request, PracticeQuestion $practiceQuestion)
    {
        $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'topic_id' => 'required|exists:topics,id',
            'question_text' => 'required|string',
            'options' => 'required|json',
            'correct_answer' => 'required|string',
        ]);

        $practiceQuestion->update($request->all());

        return redirect()->route('admin.practice-questions.index')->with('success', 'Practice question updated successfully.');
    }

    public function destroy(PracticeQuestion $practiceQuestion)
    {
        $practiceQuestion->delete();

        return redirect()->route('admin.practice-questions.index')->with('success', 'Practice question deleted successfully.');
    }
}
