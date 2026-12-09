<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

Route::get('/', function ()
    {
        return view('welcome');
});
// all seven routes made into one
Route::resource('students', StudentController::class);

Route::resource('courses', CourseController::class);


