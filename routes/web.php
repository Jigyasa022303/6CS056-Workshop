
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Create form (preserve your existing URL)
Route::get('/student/create', [StudentController::class, 'create'])
    ->name('students.create');

// Student resource routes
Route::resource('students', StudentController::class)
    ->except(['create']);
Route::resource('courses', CourseController::class);
