<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\PracticeQuestionController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\LessonContentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

require __DIR__.'/auth.php';


Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('students', [StudentController::class, 'index'])->name('students');
    Route::get('students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::get('students/export', [StudentController::class, 'export'])->name('students.export');

    Route::resource('topics', App\Http\Controllers\Admin\TopicController::class);
    Route::resource('grades', App\Http\Controllers\Admin\GradeController::class);

    Route::get('lesson-content', [LessonContentController::class, 'index'])->name('lesson-content.index');
    Route::get('lesson-content/create', [LessonContentController::class, 'create'])->name('lesson-content.create');
    Route::post('lesson-content', [LessonContentController::class, 'store'])->name('lesson-content.store');
    Route::get('lesson-content/{content}/edit', [LessonContentController::class, 'edit'])->name('lesson-content.edit');
    Route::put('lesson-content/{content}', [LessonContentController::class, 'update'])->name('lesson-content.update');
    Route::delete('lesson-content/{content}', [LessonContentController::class, 'destroy'])->name('lesson-content.destroy');

    Route::get('topics-by-grade/{grade}', function ($gradeId) {
        return App\Models\Topic::where('grade_id', $gradeId)->get();
    });

    Route::resource('practice-questions', PracticeQuestionController::class);
    Route::resource('/quizzes', QuizController::class);
    Route::resource('games', GameController::class);

    Route::resource('/courses', CourseController::class);
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
});