<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Grade;
use App\Models\LessonContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
       
        $student_grade = Auth::user()->grade;
        $gradeId = Grade::where('name', $student_grade)->pluck('id');

        // Fetch lessons and games for the student's grade
        $lessons = LessonContent::where('grade_id', $gradeId)->latest()->get();
        $games = Game::where('grade_id', $gradeId)->latest()->get();

        return view('student.dashboard', compact('lessons', 'games'));
    
    }
}
