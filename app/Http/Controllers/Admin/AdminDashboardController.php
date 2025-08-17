<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Lesson;
use App\Models\Grade;
use App\Models\Feedback;
use App\Models\LessonContent;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $studentCount = User::roleStudent()->count();
        $lessonCount = LessonContent::count();
        $gradeCount = Grade::count();
        $feedbackCount = Feedback::count();

        // For charts example (students per grade)
        $studentsPerGrade = User::select('grade')->roleStudent()
        ->groupBy('grade')
        ->selectRaw('grade, COUNT(*) as total')
        ->get();

        return view('admin.admin_dashboard', compact(
            'studentCount', 
            'lessonCount', 
            'gradeCount', 
            'feedbackCount',
            'studentsPerGrade'
        ));
    }
}
