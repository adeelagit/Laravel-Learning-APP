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
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\FeedbackController;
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

Route::get('/admin/register', [RegisteredUserController::class, 'adminCreate'])->name('admin.create');
Route::post('/admin/register', [RegisteredUserController::class, 'adminStore'])->name('admin.register');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('user.login');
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

    Route::get('/feedbacks', [FeedbackController::class, 'adminIndex'])->name('feedbacks.index');
    Route::delete('/feedbacks/{feedback}', [FeedbackController::class, 'destroy'])->name('feedbacks.destroy');
    Route::get('/feedbacks/{feedback}/reply', [FeedbackController::class,'replyForm'])->name('feedbacks.reply');
    Route::post('/feedbacks/{feedback}/reply', [FeedbackController::class,'replySubmit'])->name('feedbacks.reply.submit');


    Route::resource('/courses', CourseController::class);
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    Route::get('/games', [GameController::class, 'studentGames'])->name('games.index');
    Route::get('/lessons', [LessonContentController::class,'studentLessons'])->name('lessons.index');

    // Practice Questions
    Route::get('/practice-questions', [PracticeQuestionController::class,'studentPracticeQuestions'])->name('practice-questions');
    Route::post('/practice-questions/submit', [PracticeQuestionController::class,'submit'])->name('practice-questions.submit');


    // Quizzes
    Route::get('/quizzes', [QuizController::class,'StudentIndex'])->name('quizzes');
    Route::get('/quiz/{quiz}', [QuizController::class,'show'])->name('quiz.show');
    Route::post('/quiz/{quiz}', [QuizController::class,'submit'])->name('quiz.submit');

    Route::get('/feedback', [FeedbackController::class,'index'])->name('feedback');
    Route::post('/feedback', [FeedbackController::class,'store'])->name('feedback.store');
});