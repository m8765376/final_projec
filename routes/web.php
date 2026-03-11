<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\BranchController;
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
use App\Http\Controllers\AiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated Routes
Route::middleware(['auth', 'school.access'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Schools (Super Admin only)
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('schools', SchoolController::class);
    });

    // Branches
    Route::middleware('role:super_admin,school_admin')->group(function () {
        Route::resource('branches', BranchController::class);
    });

    // Students
    Route::middleware('role:super_admin,school_admin,branch_manager,teacher')->group(function () {
        Route::resource('students', StudentController::class);
    });

    // Teachers
    Route::middleware('role:super_admin,school_admin,branch_manager')->group(function () {
        Route::resource('teachers', TeacherController::class);
    });

    // Classes
    Route::middleware('role:super_admin,school_admin,branch_manager')->group(function () {
        Route::resource('classes', ClassController::class);
    });

    // Subjects
    Route::middleware('role:super_admin,school_admin')->group(function () {
        Route::resource('subjects', SubjectController::class);
    });

    // Attendance
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/create', [AttendanceController::class, 'create'])->name('create');
        Route::post('/', [AttendanceController::class, 'store'])->name('store');
        Route::get('/qr-scan', [AttendanceController::class, 'qrScan'])->name('qr-scan');
        Route::post('/qr-process', [AttendanceController::class, 'qrProcess'])->name('qr-process');
        Route::get('/report', [AttendanceController::class, 'report'])->name('report');
    });

    // Grades
    Route::prefix('grades')->name('grades.')->group(function () {
        Route::get('/', [GradeController::class, 'index'])->name('index');
        Route::get('/create', [GradeController::class, 'create'])->name('create');
        Route::post('/', [GradeController::class, 'store'])->name('store');
        Route::get('/report', [GradeController::class, 'report'])->name('report');
        Route::get('/{grade}', [GradeController::class, 'show'])->name('show');
    });

    // Assignments
    Route::resource('assignments', AssignmentController::class)->except(['edit', 'update']);
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::post('/submissions/{submission}/grade', [AssignmentController::class, 'gradeSubmission'])->name('submissions.grade');

    // Exams
    Route::resource('exams', ExamController::class)->except(['edit', 'update']);
    Route::get('/exams/{exam}/questions', [ExamController::class, 'questions'])->name('exams.questions');
    Route::post('/exams/{exam}/questions', [ExamController::class, 'storeQuestion'])->name('exams.questions.store');
    Route::get('/exams/{exam}/take', [ExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/submit', [ExamController::class, 'submitExam'])->name('exams.submit');
    Route::get('/exams/{exam}/result/{result}', [ExamController::class, 'result'])->name('exams.result');

    // Payments
    Route::middleware('role:super_admin,school_admin,branch_manager')->group(function () {
        Route::resource('payments', PaymentController::class)->except(['edit', 'update']);
        Route::post('/payments/{payment}/record', [PaymentController::class, 'recordPayment'])->name('payments.record');
    });

    // Messages
    Route::resource('messages', MessageController::class)->except(['edit', 'update']);

    // Honor Roll
    Route::prefix('honor')->name('honor.')->group(function () {
        Route::get('/', [HonorController::class, 'index'])->name('index');
        Route::post('/generate', [HonorController::class, 'generate'])->name('generate');
        Route::get('/{honorStudent}/certificate', [HonorController::class, 'generateCertificate'])->name('certificate');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->middleware('role:super_admin,school_admin,branch_manager')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
        Route::get('/grades', [ReportController::class, 'grades'])->name('grades');
        Route::get('/students', [ReportController::class, 'students'])->name('students');
        Route::get('/branches', [ReportController::class, 'branches'])->name('branches');
    });

    // AI Insights
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/', [AiController::class, 'index'])->name('index');
        Route::get('/assistant', [AiController::class, 'assistant'])->name('assistant');
        Route::post('/analyze-student/{student}', [AiController::class, 'analyzeStudent'])->name('analyze-student');
        Route::post('/analyze-class/{class}', [AiController::class, 'analyzeClass'])->name('analyze-class');
        Route::post('/insights/{insight}/read', [AiController::class, 'markRead'])->name('mark-read');
    });
});
