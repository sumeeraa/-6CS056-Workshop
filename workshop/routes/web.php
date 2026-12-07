<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('courses.index');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Course search route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Student data route (must be before resource route)
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student resource routes
    Route::resource('students', StudentController::class);

    // Course resource routes
    Route::resource('courses', CourseController::class);

});
