<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // 🔹 Browse (List all students)
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // 🔹 Show Add Form
    public function create()
    {
        return view('students.create');
    }

    // 🔹 Store New Student
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
            'age'   => 'required|integer'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully!');
    }

    // 🔹 Read (Single Student Details)
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // 🔹 Show Edit Form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // 🔹 Update Student
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
            'age'   => 'required|integer'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully!');
    }

    // 🔹 Delete Student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully!');
    }
}
