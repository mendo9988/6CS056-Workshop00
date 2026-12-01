<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // lists all student
    public function index() {
        $students = Student::all();
        return view('student.list', [
            'students' => $students,
        ]);
    }
    // detail of single student
    public function show($id) {
    $student = Student::findOrFail($id);
    return view('student.detail', [
        'student' => $student,
    ]);
    }

    // create student
    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:250',
                'email' => 'required|email|max:255|unique:students,email',
                'phone' => 'required|string|max:20',
                'address' => 'nullable|string|max:259',
                'date_of_birth' => 'nullable|date'
            ]
        );
        $student = Student::create($validated);
        return redirect()
        ->route('students.index')
        ->with('success', "Student {$student->name} created successfully!");
    }

    // edit
    public function edit($id)  {
        $student = Student::firstOrFail($id);
        return view('student.edit', 
        [
            'student' => $student
        ]);
    }
    // update
    public function update(Request $request, $id) {
        $student = Student::findOrFail($id);

        $validated = $request->validate(
            [
                'name' => 'required|max:255|string',
                'email' => 'email|required|max:255',
                    Rule::unique('students')->ignore($student->id),
                'phone' => 'required|string|max:10',
                'address' => 'nullable|string|max:250',
                'date_of_birth' => 'nullable|string|max:500'
            ]
        );

        $student->update($validated);

        return redirect()
        ->route('students.show', $student->id)
        ->with('success', 'Student updated successfully');
    }

    // delte logic. 
    // remove studetn row by id
    public function destroy($id) {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()
        ->route('students.index')
        ->with('success', 'Student delted successfully')
        ;
    }
}
