<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

    Route::middleware('role:teacher')->group(function (): void {
        Route::resource('courses', CourseController::class)
            ->except(['index', 'show']);

        Route::resource('courses.lessons', LessonController::class)
            ->except(['index', 'show']);

        Route::resource('courses.assignments', AssignmentController::class)
            ->except(['index', 'show']);

        Route::get('/assignments/{assignment}/submissions', [SubmissionController::class, 'index'])
            ->name('assignments.submissions.index');
        Route::get('/submissions/{submission}/grade', [SubmissionController::class, 'edit'])
            ->name('submissions.grade.edit');
        Route::patch('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])
            ->name('submissions.grade.update');
    });

    Route::middleware('role:student')->group(function (): void {
        Route::post('/courses/{course}/enrollments', [EnrollmentController::class, 'store'])
            ->name('courses.enrollments.store');
        Route::get('/assignments/{assignment}/submissions/create', [SubmissionController::class, 'create'])
            ->name('assignments.submissions.create');
        Route::post('/assignments/{assignment}/submissions', [SubmissionController::class, 'store'])
            ->name('assignments.submissions.store');
    });
});
