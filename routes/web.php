<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    
    // Classroom Management
    Route::resource('classes', App\Http\Controllers\Admin\ClassController::class);
    
    // Assignment Management
    Route::resource('assignments', App\Http\Controllers\Admin\AssignmentController::class);
    
    // Exam Management
    Route::resource('exams', App\Http\Controllers\Admin\ExamController::class);
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [App\Http\Controllers\Admin\ReportController::class, 'generate'])->name('reports.generate');
    Route::post('/reports/export', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
});

// Teacher Routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('dashboard');
    
    // Classroom Management
    Route::resource('classes', App\Http\Controllers\Teacher\ClassController::class);
    
    // Assignment Management
    Route::resource('assignments', App\Http\Controllers\Teacher\AssignmentController::class);
    
    // Exam Management
    Route::resource('exams', App\Http\Controllers\Teacher\ExamController::class);
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\Teacher\ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [App\Http\Controllers\Teacher\ReportController::class, 'generate'])->name('reports.generate');
    Route::post('/reports/export', [App\Http\Controllers\Teacher\ReportController::class, 'export'])->name('reports.export');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
    
    // Classroom Enrollment
    Route::get('/classes', [App\Http\Controllers\Student\ClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/join', [App\Http\Controllers\Student\ClassController::class, 'join'])->name('classes.join');
    Route::post('/classes/enroll', [App\Http\Controllers\Student\ClassController::class, 'enroll'])->name('classes.enroll');
    Route::get('/classes/{classroom}', [App\Http\Controllers\Student\ClassController::class, 'show'])->name('classes.show');
    
    // Assignments List
    Route::get('/assignments', [App\Http\Controllers\Student\AssignmentController::class, 'index'])->name('assignments.index');
    
    // Assignment Submission
    Route::get('/assignments/{assignment}', [App\Http\Controllers\Student\SubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/assignments/{assignment}/submit', [App\Http\Controllers\Student\SubmissionController::class, 'submit'])->name('submissions.submit');
    
    // Exams List
    Route::get('/exams', [App\Http\Controllers\Student\ExamController::class, 'index'])->name('exams.index');
    
    // Exam Taking
    Route::get('/exams/{exam}/start', [App\Http\Controllers\Student\ExamController::class, 'start'])->name('exams.start');
    Route::post('/exams/{exam}/submit', [App\Http\Controllers\Student\ExamController::class, 'submit'])->name('exams.submit');
    Route::get('/exams/{exam}/result', [App\Http\Controllers\Student\ExamController::class, 'result'])->name('exams.result');
    
    // My Grades
    Route::get('/grades', [App\Http\Controllers\Student\GradeController::class, 'index'])->name('grades.index');
});

require __DIR__.'/auth.php';
