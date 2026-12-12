<?php

use App\Http\Controllers\Api\CourseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;


Route::name('api.')->group(function () {
    Route::apiResource('students', StudentController::class);
    Route::apiResource('courses', CourseController::class);
});