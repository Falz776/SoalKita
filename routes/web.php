<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role . '.dashboard'))
        ->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('subjects', \App\Http\Controllers\Admin\SubjectController::class)->except('show');
        Route::resource('classrooms', \App\Http\Controllers\Admin\ClassroomController::class);
        Route::post('classrooms/{classroom}/students', [\App\Http\Controllers\Admin\ClassroomController::class, 'addStudent'])->name('classrooms.students.store');
        Route::delete('classrooms/{classroom}/students/{user}', [\App\Http\Controllers\Admin\ClassroomController::class, 'removeStudent'])->name('classrooms.students.destroy');
    });

    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'guru'])->name('dashboard');
        Route::resource('questions', \App\Http\Controllers\Guru\QuestionController::class);
        Route::resource('exams', \App\Http\Controllers\Guru\ExamController::class);
        Route::get('exams/{exam}/results', [\App\Http\Controllers\Guru\ExamResultController::class, 'show'])->name('exams.results');
        Route::get('exams/{exam}/results/excel', [\App\Http\Controllers\Guru\ExamResultController::class, 'excel'])->name('exams.results.excel');
        Route::get('exams/{exam}/results/pdf', [\App\Http\Controllers\Guru\ExamResultController::class, 'pdf'])->name('exams.results.pdf');
    });

    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'user'])->name('dashboard');
        Route::get('exams', [\App\Http\Controllers\User\ExamController::class, 'index'])->name('exams.index');
        Route::get('exams/{exam}', [\App\Http\Controllers\User\ExamController::class, 'show'])->name('exams.show');
        Route::post('exams/{exam}/start', [\App\Http\Controllers\User\ExamController::class, 'start'])->name('exams.start');
        Route::get('exams/{exam}/take', [\App\Http\Controllers\User\ExamController::class, 'take'])->name('exams.take');
        Route::post('exams/{exam}/answer', [\App\Http\Controllers\User\ExamController::class, 'answer'])->name('exams.answer');
        Route::post('exams/{exam}/submit', [\App\Http\Controllers\User\ExamController::class, 'submit'])->name('exams.submit');
        Route::get('exams/{exam}/result', [\App\Http\Controllers\User\ExamController::class, 'result'])->name('exams.result');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
