<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Game;
use App\Models\Grade;
use App\Models\LessonContent;
use App\Models\PracticeQuestion;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
       
        $student_grade = Auth::user()->grade;
        $gradeId = Grade::where('name', $student_grade)->pluck('id');

        // Fetch lessons and games for the student's grade
        $latestLessons = LessonContent::where('grade_id', $gradeId)->latest()->take(3)->get();
        $games = Game::where('grade_id', $gradeId)->latest()->take(3)->get();
        $practiceQuestions = PracticeQuestion::with('options')
                        ->where('grade_id', $gradeId)
                        ->inRandomOrder()
                        ->take(5)
                        ->get();

        // Fetch quizzes and attempts
        $quizzes = Quiz::where('grade_id', $gradeId)->latest()->get();
        $quizAttempts = QuizAttempt::where('student_id', Auth::user()->id)->get()->keyBy('quiz_id');

        // Per-topic progress calculation
        $topics = Topic::all();
        $topicProgress = [];

        foreach($topics as $topic) {
            $topicQuizzes = $quizzes->where('topic_id', $topic->id);
            $total = $topicQuizzes->count();
            $completed = 0;
            if($total > 0){
                foreach($topicQuizzes as $quiz) {
                if(isset($quizAttempts[$quiz->id])) $completed++;
            }
            $percent = $total > 0 ? round(($completed / $total) * 100) : 0;
            $topicProgress[] = [
                'topic' => $topic,
                'total' => $total,
                'completed' => $completed,
                'percent' => $percent
            ];
            }
            
        }
        $unreadFeedbackCount = Feedback::where('student_id', Auth::id())
                                ->where('status','addressed')
                                ->where('is_read', false)
                                ->count();

        return view('student.dashboard', compact('latestLessons', 'games','practiceQuestions','quizzes','quizAttempts','topicProgress','unreadFeedbackCount'));
    
    }
}
