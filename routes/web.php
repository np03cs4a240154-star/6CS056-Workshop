
<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// ==========================================
// STUDENT ROUTES (MVC)
// ==========================================

Route::resource('students', StudentController::class);


// ==========================================
// COURSE ROUTES (MVC)
// ==========================================

Route::resource('courses', CourseController::class);
