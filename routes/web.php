<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Public homepage
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('courses.index');
    }

    return redirect()->route('login');
});

// Guest routes: only users who are not logged in
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

// Protected routes: only logged-in users
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/students/create', [StudentController::class, 'create'])
        ->name('students.create');

    Route::resource('students', StudentController::class)
        ->except(['create']);

    Route::resource('courses', CourseController::class);
});

