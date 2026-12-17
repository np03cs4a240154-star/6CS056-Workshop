<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::view('/', 'welcome')->name('home');

// Public authentication routes
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected application routes
Route::middleware('auth')->group(function () {

    // Student data for search and pagination
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    Route::resource('students', StudentController::class);

    // Course search
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    Route::resource('courses', CourseController::class);

});