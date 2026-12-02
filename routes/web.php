<?php

use App\Models\Student;
use App\Models\Course;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;

// Route::get('/user', [UserController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});

// connect route to StudentController.php
// list students
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

// create student
Route::get('/students/create', [StudentController::class, 'create'])
->name('students.create');

// insert to table
Route::post('/students',[StudentController::class, 'store'])
->name('students.store');

// show student detail
route::get('/students/{id}', [StudentController::class, 'show'])
->name('students.show');

// edit student details
route::get('/students/{id}/edit', [StudentController::class, 'edit'])
->name('students.edit');

// update student details
route::put('/students/{id}', [StudentController::class, 'update'])
->name('students.update');

// delete student
route::delete('/students/{id}', [StudentController::class, 'destroy'])
->name('students.destroy');

// all seven routes made into one
Route::resource('students', StudentController::class);



// start of course create
Route::get('/courses', function () {
    return view('course.list', [
        'courses' => Course::all(),
    ]);
})->name('courses.index');

Route::get('/courses/create', function()
{
    return view("course.create");
});

Route::post('/courses', function(Request $request)
{
    $validated = $request->validate([
        'name'=>'required|max:255|string',
        'description'=>'nullable',
        'duration'=>'integer|required',
        'fee'=>'required',
        'difficulty'=>'nullable',
        'is_active'=>'required'    
        ]);
    $course = Course::create($validated);
    return redirect()->route('courses.index')
    ->with('success', "Course {$course->name} created successfully!");
});
// course detail
Route::get('/courses/{id}', function($id)
{
    $course = Course::findOrFail($id);
    return view('course.detail', 
    [
        'course' => $course
    ]
    );
}
);
// edit course
Route::get('/courses/{id}', function($id)
{
    $course = Course::findOrFail($id);
    return view('course.edit', [
        'course' => $course
    ]);
});

Route::put('/courses/{id}', function (Request $request, $id) {
    $course = Course::findOrFail($id);

    $validated = $request->validate([
        'name'=>'required|max:255|string',
        'description'=>'string',
        'duration'=>'required',
        'fee'=>'required',
        'difficulty'=>'required',
        'status'=>'required'
    ]);
    $course->update[$validated];
    return redirect('/courses/'.$course->id)
    ->with('success', "Course updated succesfully");
});
// delte course
Route::delete('/course/{id}', function ($id) {
    $course = Course::findOrFail($id);

    $course->delete();
    return redirect('/courses')
    ->with('success', 'Course deleted successfully');
});
