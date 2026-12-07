<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Homepage - Redirect to Training Institute
Route::redirect('/', '/courses');

// Guest Routes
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

// Protected Routes
Route::middleware('auth')->group(function () {

    // Student Search and Pagination - Workshop 5
    Route::get('students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student CRUD Routes
    Route::resource('students', StudentController::class);

    // Course Search - Workshop 5
    Route::get('courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course CRUD Routes
    Route::resource('courses', CourseController::class);

    // Logout Route
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
