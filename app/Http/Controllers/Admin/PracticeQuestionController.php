<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PracticeQuestion;
use App\Models\Grade;
use App\Models\PracticeOption;
use App\Models\PracticeQuestionAttempt;
use App\Models\Topic;
use Illuminate\Support\Facades\Auth;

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
            'question_type' => 'required|in:radio,checkbox',
            'options' => 'required|array|min:2',
            'options.*.text' => 'required|string',
            'correct_answer' => 'required|array|min:1'
        ]);

        $question = PracticeQuestion::create([
            'grade_id' => $request->grade_id,
            'topic_id' => $request->topic_id,
            'question_text' => $request->question_text,
            'question_type' => $request->question_type,
        ]);

         // Save options
        foreach ($request->options as $index => $opt) {
            PracticeOption::create([
                'practice_question_id' => $question->id,
                'option_text' => $opt['text'],
                'is_correct' => in_array($index, array_map('intval', $request->correct_answer)),
            ]);
        }

        return redirect()->route('admin.practice-questions.index')->with('success', 'Practice question created successfully.');
    }

    public function edit($id)
    {
        $question = PracticeQuestion::with('options')->findOrFail($id);
        $grades = Grade::all();
        $topics = Topic::all();
        return view('admin.practice-questions.edit', compact('question', 'grades', 'topics'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'grade_id' => 'required|exists:grades,id',
        'topic_id' => 'required|exists:topics,id',
        'question_text' => 'required|string',
        'question_type' => 'required|in:radio,checkbox',
        'options' => 'required|array|min:2',
    ]);

    $question = PracticeQuestion::findOrFail($id);
    $question->update([
        'grade_id' => $request->grade_id,
        'topic_id' => $request->topic_id,
        'question_text' => $request->question_text,
        'question_type' => $request->question_type,
    ]);

    // Remove old options
    $question->options()->delete();

    // Re-add updated options
    foreach ($request->options as $index => $optionText) {
        $isCorrect = false;

        if ($request->question_type === 'radio') {
            $isCorrect = ($request->correct_option == $index);
        } elseif ($request->question_type === 'checkbox') {
            $isCorrect = in_array($index, $request->correct_options ?? []);
        }

        $question->options()->create([
            'option_text' => $optionText,
            'is_correct' => $isCorrect
        ]);
    }

    return redirect()->route('admin.practice-questions.index')
                     ->with('success', 'Question updated successfully!');
    }

    public function destroy(PracticeQuestion $practiceQuestion)
    {
        $practiceQuestion->delete();

        return redirect()->route('admin.practice-questions.index')->with('success', 'Practice question deleted successfully.');
    }

    public function studentPracticeQuestions(){
        $grade = Auth::user()->grade;
        $gradeId = Grade::where('name',$grade)->pluck('id');

        $questions = PracticeQuestion::with('options')
                        ->where('grade_id', $gradeId)
                        ->latest()
                        ->get();

        $student = Auth::user();
        $attempts = $student->practiceAttempts->keyBy('practice_question_id');
        return view('student.practice_questions.index', compact('questions','attempts'));
    }

    public function submit(Request $request){
        $grade = auth()->user()->grade;
        $gradeId = grade::where('name',$grade)->pluck('id');
        
        $questions = PracticeQuestion::with('options')
                    ->where('grade_id', $gradeId)
                    ->get();

        $score = 0;

    foreach($questions as $question){
        $answer = $request->input('question_'.$question->id);
        $correctOptions = $question->options->where('is_correct',1)->pluck('id')->toArray();

        $isCorrect = false;
        $submitted = is_array($answer) ? $answer : [$answer];

        if($question->question_type == 'radio'){
            $isCorrect = in_array($answer, $correctOptions);
        } else {
            $isCorrect = array_diff($correctOptions, $submitted) === [] && array_diff($submitted, $correctOptions) === [];
        }

        // Save attempt
        PracticeQuestionAttempt::updateOrCreate(
            [
                'student_id' => Auth::user()->id,
                'practice_question_id' => $question->id
            ],
            [
                'submitted_options' => json_encode($submitted),
                'is_correct' => $isCorrect
            ]
        );

        if($isCorrect) $score++;
    }

    return redirect()->route('student.practice-questions')->with('success', "You scored $score out of ".$questions->count());
    }

}
