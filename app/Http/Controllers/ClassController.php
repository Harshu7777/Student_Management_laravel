<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Division;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with(['division', 'teacher'])->get();
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $divisions = Division::all();
        $teachers = Teacher::all();
        return view('classes.create', compact('divisions', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'division_id' => 'required|exists:divisions,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'description' => 'nullable',
        ]);

        SchoolClass::create($request->all());
        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function edit(SchoolClass $class)
    {
        $divisions = Division::all();
        $teachers = Teacher::all();
        return view('classes.edit', compact('class', 'divisions', 'teachers'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $request->validate([
            'name' => 'required',
            'division_id' => 'required|exists:divisions,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $class->update($request->all());
        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
