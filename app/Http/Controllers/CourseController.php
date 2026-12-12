<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();

        return view('course.list', ['courses' => $courses]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('course.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $course = Course::create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('sucess', "Course {$course->name} created cussessfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('course.detail', ['course' => $course]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return view('course.edit', [
            'course' => $course,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // the 2nd parameter replaces findorFail code
    public function update(Request $request, Course $course)
    {
        // previously did this
        // $course = Course::findOrFail($id);

        // $validated = $request->validate([
        //     'name' => 'required|string|max:255',
        //     'description' => 'string|required|max:500',
        //     'duration' => 'integer',
        //     'fee' => 'decimal',
        //     'difficulty' => 'enum',
        //     'is_active' => 'tinyint',
        // ]);

        // used DRY rule to replace the above code
        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
