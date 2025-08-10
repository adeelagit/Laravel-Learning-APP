<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Grade;
use App\Models\Topic;
use App\Models\PracticeQuestion;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::with(['grade', 'topic'])->latest()->paginate(10);
        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $grades = Grade::all();
        $topics = Topic::all();
        $questions = PracticeQuestion::all();
        return view('admin.quizzes.create', compact('grades', 'topics', 'questions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'topic_id' => 'required|exists:topics,id',
            'questions' => 'required|array|min:1',
            'questions.*' => 'exists:practice_questions,id',
        ]);

        $quiz = Quiz::create($request->only(['title', 'grade_id', 'topic_id']));
        $quiz->questions()->sync($request->questions);

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz created successfully.');
    }

    public function edit(Quiz $quiz)
    {
        $grades = Grade::all();
        $topics = Topic::where('grade_id', $quiz->grade_id)->get();
        $questions = PracticeQuestion::all();
        $selectedQuestions = $quiz->questions()->pluck('practice_question_id')->toArray();

        return view('admin.quizzes.edit', compact('quiz', 'grades', 'topics', 'questions', 'selectedQuestions'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'topic_id' => 'required|exists:topics,id',
            'questions' => 'required|array|min:1',
            'questions.*' => 'exists:practice_questions,id',
        ]);

        $quiz->update($request->only(['title', 'grade_id', 'topic_id']));
        $quiz->questions()->sync($request->questions);

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz updated successfully.');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz deleted successfully.');
    }
}
