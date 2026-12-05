<?php

use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\CoursePlayerController;
use App\Http\Controllers\Web\ExaminationController;
use App\Http\Controllers\Web\InstructorDashboardController;
use App\Http\Controllers\Web\LearnerDashboardController;
use App\Http\Controllers\Web\LearnerPortalController;
use App\Http\Controllers\Web\PublicVerificationController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Student / Learner / Officer Portal Routes
Route::get('/dashboard', [LearnerDashboardController::class, 'index'])->name('dashboard');
Route::get('/catalogue', [LearnerPortalController::class, 'catalogue'])->name('learner.catalogue');
Route::get('/my-certificates', [LearnerPortalController::class, 'certificates'])->name('learner.certificates');
Route::get('/my-examinations', [LearnerPortalController::class, 'examinations'])->name('learner.examinations');

// Course Player & Lesson Player Routes
Route::get('/courses/{uuid}', [CoursePlayerController::class, 'show'])->name('courses.player');
Route::get('/courses/{uuid}/lessons/{lessonId}', [CoursePlayerController::class, 'show'])->name('courses.player.lesson');

// Formal Examination Routes
Route::get('/examinations/{uuid}', [ExaminationController::class, 'show'])->name('examinations.show');
Route::post('/examinations/{uuid}/submit', [ExaminationController::class, 'submit'])->name('examinations.submit');
Route::get('/examinations/{uuid}/result', [ExaminationController::class, 'result'])->name('examinations.result');

// Public Certificate Verification Route
Route::get('/verify/certificate/{token}', [PublicVerificationController::class, 'verify'])->name('certificate.verify');

// Superadmin Governance Portal Routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/officers', [AdminDashboardController::class, 'officers'])->name('admin.officers');
    Route::post('/officers/create', [AdminDashboardController::class, 'createOfficer'])->name('admin.officers.create');
    Route::get('/training-rules', [AdminDashboardController::class, 'trainingRules'])->name('admin.training-rules');
    Route::post('/training-rules/create', [AdminDashboardController::class, 'createTrainingRule'])->name('admin.training-rules.create');
    Route::get('/audit-logs', [AdminDashboardController::class, 'auditLogs'])->name('admin.audit-logs');
});

// Teacher / Lecturer / Examiner Portal Routes
Route::prefix('instructor')->group(function () {
    Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('instructor.dashboard');
    Route::get('/courses/create', [InstructorDashboardController::class, 'createCourse'])->name('instructor.courses.create');
    Route::post('/courses/store', [InstructorDashboardController::class, 'storeCourse'])->name('instructor.courses.store');
    Route::get('/grading', [InstructorDashboardController::class, 'gradingQueue'])->name('instructor.grading');
});
