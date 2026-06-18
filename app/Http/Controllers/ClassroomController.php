<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;

class ClassroomController extends Controller
{
     public function index()
    {
        $classrooms = Classroom::withCount('teachers','students')->latest()->paginate(10);
        return view('classrooms.index', compact('classrooms'));
    }


    public function create()
{
    return view('classrooms.create');
}


public function store(Request $request)
{
    
    $validated = $request->validate([
        'name' => 'required|max:150',
        'description' => 'nullable',
        'capacity' => 'required|integer|min:1',
    ]);

    Classroom::create($validated);
    

    return redirect()->route('classrooms.index')->with('success', 'Classroom created successfully.');
}

public function edit(Classroom $classroom)
{
    return view('classrooms.edit', compact('classroom'));
}
public function update(Request $request, Classroom $classroom)
{
    $validated = $request->validate([
        'name' => 'required|max:150',
        'description' => 'nullable',
        'capacity' => 'required|integer|min:1',
    ]);

    $classroom->update($validated);

    return redirect()->route('classrooms.index')->with('success', 'Classroom updated successfully.');
}

public function destroy(Classroom $classroom)
{
    $classroom->delete();

   // return redirect('/classrooms')->with('success', 'Classroom deleted successfully.');
   return redirect()->route('classrooms.index')->with('success', 'Classroom deleted successfully.');
}
}
