<?php

use App\Http\Controllers\Api\CourceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;


Route::apiResource('students', StudentController::class);
Route::apiResource('courses', CourceController::class);