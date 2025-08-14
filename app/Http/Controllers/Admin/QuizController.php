<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Grade;
use App\Models\Topic;
use App\Models\PracticeQuestion;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function StudentIndex(){
        $grade = Auth::user()->grade;
        $gradeId = Grade::where('name',$grade)->pluck('id');
        
        $quizzes = Quiz::where('grade_id', $gradeId)->latest()->get();
        return view('student.quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('questions.options');
        return view('student.quizzes.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $quiz->load('questions.options');
        $score = 0;

        foreach($quiz->questions as $question){
            $answer = $request->input('question_'.$question->id);
            $correctOptions = $question->options->where('is_correct',1)->pluck('id')->toArray();

            if($question->question_type == 'radio' && in_array($answer, $correctOptions)){
                $score++;
            } elseif($question->question_type == 'checkbox'){
                $submitted = is_array($answer) ? $answer : [];
                if(array_diff($correctOptions, $submitted) === [] && array_diff($submitted, $correctOptions) === []){
                    $score++;
                }
            }
        }

        // Save quiz attempt
        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => auth()->id(),
            'score' => $score,
            'total_questions' => $quiz->questions->count(),
        ]);

        return redirect()->route('student.quizzes')->with('success', "You scored $score out of ".$quiz->questions->count());
    }
}
