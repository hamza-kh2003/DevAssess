<?php

use App\Http\Controllers\Developer\ExamAttemptController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Developer\ExamController as DevExamController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:developer'])->group(function () {
    Route::get('/', function () {
        return view('developer.dashboard');
    })->name('developer.dashboard');

   
  Route::get('/exams', [DevExamController::class, 'index'])->name('developer.exams');

Route::get('/exams/{exam}/instructions', [DevExamController::class, 'instructions'])->name('developer.exams.instructions');

    Route::get('/exams-history', function () {
        return view('developer.exams-history');
    })->name('developer.exams-history');

    Route::get('/result', function () {
        return view('developer.result');
    })->name('developer.result');

        Route::post('/exams/{exam}/start', [ExamAttemptController::class, 'start'])->name('developer.exams.start');
    Route::get('/attempts/{attempt}', [ExamAttemptController::class, 'show'])->name('developer.attempts.show');
    Route::post('/attempts/{attempt}/submit', [ExamAttemptController::class, 'submit'])->name('developer.attempts.submit');
    Route::get('/attempts/{attempt}/result', [ExamAttemptController::class, 'result'])->name('developer.attempts.result');
    Route::get('/profile', function () {
        return view('developer.profile');
    })->name('developer.profile');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/fields-management', function () {
        return view('admin.fields-management');
    })->name('fields-management');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/exams-management', function () {
        return view('admin.exams-management');
    })->name('exams-management');

      Route::get('/developer-results', [ResultController::class, 'index'])->name('developer-results');
    Route::get('/developer-results/export', [ResultController::class, 'export'])->name('developer-results.export');

    Route::get('/developers', function () {
        return view('admin.developers');
    })->name('developers');

    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('profile');

    Route::get('/exams/create', [ExamController::class, 'create'])->name('exams.create');
    Route::post('/exams', [ExamController::class, 'store'])->name('exams.store');
});