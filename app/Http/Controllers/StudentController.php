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
    public function show(Student $student) {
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
        $student = Student::create($request->validate($this->rules()));
        return redirect()
        ->route('students.index')
        ->with('success', "Student {$student->name} created successfully!");
    }


    // edit
    public function edit(Student $student)  {
        
        return view('student.edit', 
        [
            'student' => $student,
        ]);
    }
    // update
    public function update(Request $request, Student $student) {

        $student->update($request->validate($this->rules($student)));

        return redirect()
        ->route('students.show', $student)
        ->with('success', 'Student updated successfully');
    }

    // delte logic. 
    // remove studetn row by id
    public function destroy(Student $student) {
        $student->delete();

        return redirect()
        ->route('students.index')
        ->with('success', 'Student deleted successfully')
        ;
    }

    // for DRY problem. similar validation is used for store and update function
    private function rules(?Student $student = null) : array {
        return
        [
            'name' => 'required|max:255|string',
            'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student?->id)],
            'phone' => 'required|string|max:10',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date'
        ];
    }

}
