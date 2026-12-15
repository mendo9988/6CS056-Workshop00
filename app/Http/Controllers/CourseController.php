<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::latest()->get();
        } else {
            $courses = $request->user()->courses()->latest()->get();
        }

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $isAdmin = $request->user()->role === 'admin';

        $query = $isAdmin
            ? Course::with('user:id,name,email')->latest()
            : $request->user()->courses()->latest();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        return response()->json([
            'courses'  => $query->get(),
            'is_admin' => $isAdmin,
        ]);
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
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('sucess', "Course {$course->name} created cussessfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {

        Gate::authorize('manage-course', $course);
        return view('course.detail', ['course' => $course]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);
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
        Gate::authorize('manage-course', $course);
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
        Gate::authorize('manage-course', $course);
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
