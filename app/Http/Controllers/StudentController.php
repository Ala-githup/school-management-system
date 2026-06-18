<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classroom;

class StudentController extends Controller
{
     public function index()
    {
        $students = Student::with('classroom')->latest()->paginate(10);
        return view('students.index', compact('students'));
    }
     public function create()
{
      $classrooms = Classroom::pluck('name', 'id');

    return view('students.create', compact('classrooms'));
}
public function store(Request $request)
{
   
$validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|max:150|unique:students,email',
        'phone' => 'nullable|max:20',
        'birth_date' => 'nullable|date',
        'classroom_id' => 'required|exists:classrooms,id',
    ]);

    Student::create($validated);

    return redirect()->route('students.index');
}




public function edit(Student $student)
{
    $classrooms = Classroom::pluck('name', 'id');
    return view('students.edit', compact('student','classrooms'));
}
public function update(Request $request, Student $student)
{
    $validated = $request->validate([
       'name' => 'required',
        'email' => 'required|email|max:150|unique:students,email,' . $student->id,
        'phone' => 'nullable|max:20',
        'birth_date' => 'nullable|date',
        'classroom_id' => 'required|exists:classrooms,id',
    ]);

    $student->update($validated);

    return redirect()->route('students.index')->with('success', 'student updated successfully.');
}

public function destroy(Student $students)
{
    $students->delete();

   // return redirect('/classrooms')->with('success', 'Classroom deleted successfully.');
   return redirect()->route('students.index')->with('success', 'student deleted successfully.');
}
}
