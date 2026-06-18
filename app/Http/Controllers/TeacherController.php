<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Classroom;

class TeacherController extends Controller
{
      public function index()
    {
        $teachers = Teacher::with('classroom')->latest()->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

     public function create()
{
      $classrooms = Classroom::pluck('name', 'id');

    return view('teachers.create', compact('classrooms'));
}
public function store(Request $request)
{
   
$validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|max:150|unique:teachers,email',
        'phone' => 'nullable|max:20',
        'specialization' => 'nullable|max:100',
        'classroom_id' => 'required|exists:classrooms,id',
    ]);

    Teacher::create($validated);

    return redirect()->route('teachers.index');
}

public function edit(Teacher $teacher)
{
    $classrooms = Classroom::pluck('name', 'id');
    return view('teachers.edit', compact('teacher','classrooms'));
}
public function update(Request $request, Teacher $teacher)
{
    $validated = $request->validate([
       'name' => 'required',
        'email' => 'required|email|max:150|unique:teachers,email,' . $teacher->id,
        'phone' => 'nullable|max:20',
        'specialization' => 'nullable|max:100',
        'classroom_id' => 'required|exists:classrooms,id',
    ]);

    $teacher->update($validated);

    return redirect()->route('teachers.index')->with('success', 'teacher updated successfully.');
}

public function destroy(Teacher $teacher)
{
    $teacher->delete();

   // return redirect('/classrooms')->with('success', 'Classroom deleted successfully.');
   return redirect()->route('teachers.index')->with('success', 'teacher deleted successfully.');
}

}
