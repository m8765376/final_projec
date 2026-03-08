<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\HonorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AIController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', fn() => redirect('/login'));

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Students CRUD
    Route::resource('students', StudentController::class);

    // Teachers CRUD
    Route::resource('teachers', TeacherController::class);

    // Classes CRUD
    Route::resource('classes', ClassController::class);

    // Subjects CRUD
    Route::resource('subjects', SubjectController::class);

    // Attendance
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/create', [AttendanceController::class, 'create'])->name('create');
        Route::post('/', [AttendanceController::class, 'store'])->name('store');
        Route::post('/scan-qr', [AttendanceController::class, 'scanQr'])->name('scan-qr');
        Route::get('/report', [AttendanceController::class, 'report'])->name('report');
    });

    // Grades
    Route::prefix('grades')->name('grades.')->group(function () {
        Route::get('/', [GradeController::class, 'index'])->name('index');
        Route::get('/create', [GradeController::class, 'create'])->name('create');
        Route::post('/', [GradeController::class, 'store'])->name('store');
        Route::get('/student/{student}', [GradeController::class, 'studentReport'])->name('student-report');
    });

    // Assignments
    Route::resource('assignments', AssignmentController::class);
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::post('/submissions/{submission}/grade', [AssignmentController::class, 'gradeSubmission'])->name('submissions.grade');

    // Exams
    Route::resource('exams', ExamController::class)->except(['edit', 'update']);
    Route::get('/exams/{exam}/questions', [ExamController::class, 'questions'])->name('exams.questions');
    Route::post('/exams/{exam}/questions', [ExamController::class, 'storeQuestion'])->name('exams.store-question');
    Route::get('/exams/{exam}/take', [ExamController::class, 'take'])->name('exams.take');
    Route::post('/exam-attempts/{attempt}/submit', [ExamController::class, 'submitExam'])->name('exams.submit-attempt');
    Route::get('/exam-attempts/{attempt}/result', [ExamController::class, 'result'])->name('exams.result');
    Route::post('/exams/{exam}/publish', [ExamController::class, 'publish'])->name('exams.publish');

    // Payments
    Route::resource('payments', PaymentController::class)->except(['edit', 'update']);
    Route::post('/payments/{payment}/pay', [PaymentController::class, 'recordPayment'])->name('payments.pay');

    // Messages
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/inbox', [MessageController::class, 'inbox'])->name('inbox');
        Route::get('/sent', [MessageController::class, 'sent'])->name('sent');
        Route::get('/compose', [MessageController::class, 'compose'])->name('compose');
        Route::post('/send', [MessageController::class, 'send'])->name('send');
        Route::get('/{message}', [MessageController::class, 'show'])->name('show');
        Route::post('/{message}/reply', [MessageController::class, 'reply'])->name('reply');
        Route::delete('/{message}', [MessageController::class, 'destroy'])->name('destroy');
    });

    // Honor Students
    Route::prefix('honor')->name('honor.')->group(function () {
        Route::get('/', [HonorController::class, 'index'])->name('index');
        Route::post('/calculate', [HonorController::class, 'calculate'])->name('calculate');
        Route::get('/{honor}/certificate', [HonorController::class, 'generateCertificate'])->name('certificate');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
        Route::get('/grades', [ReportController::class, 'grades'])->name('grades');
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/students', [ReportController::class, 'students'])->name('students');
    });

    // AI Features
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/', [AIController::class, 'index'])->name('index');
        Route::post('/analyze-student', [AIController::class, 'analyzeStudent'])->name('analyze-student');
        Route::post('/study-plan', [AIController::class, 'suggestStudyPlan'])->name('study-plan');
        Route::post('/summarize', [AIController::class, 'summarizeLesson'])->name('summarize');
        Route::get('/weak-students', [AIController::class, 'detectWeakStudents'])->name('weak-students');
    });
});
