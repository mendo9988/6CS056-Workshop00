<?php

use App\Models\Student;
use App\Models\Course;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// all seven routes made into one
Route::resource('students', StudentController::class);

Route::resource('courses', CourseController::class);


