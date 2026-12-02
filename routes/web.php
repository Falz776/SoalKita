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
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        Route::resource('subjects', \App\Http\Controllers\Admin\SubjectController::class)->except('show');
        Route::resource('classrooms', \App\Http\Controllers\Admin\ClassroomController::class);
        Route::post('classrooms/{classroom}/students', [\App\Http\Controllers\Admin\ClassroomController::class, 'addStudent'])->name('classrooms.students.store');
        Route::delete('classrooms/{classroom}/students/{user}', [\App\Http\Controllers\Admin\ClassroomController::class, 'removeStudent'])->name('classrooms.students.destroy');
    });

    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::view('/dashboard', 'guru.dashboard')->name('dashboard');
        Route::resource('questions', \App\Http\Controllers\Guru\QuestionController::class);
        Route::resource('exams', \App\Http\Controllers\Guru\ExamController::class);
    });

    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::view('/dashboard', 'user.dashboard')->name('dashboard');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
