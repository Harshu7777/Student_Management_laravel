<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\ClassSubjectTeacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    // Get all classes
    public function index()
    {
        $data = SchoolClass::with(['division', 'teacher', 'subjects'])->get();
        return response()->json($data);
    }

    // Create class
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:classes,name',
            'division_id' => 'required|exists:divisions,id',
            'is_subject_based' => 'required|boolean',
            'teacher_id' => 'nullable|exists:teachers,id',
            'description' => 'nullable|string',
            'assignments' => 'nullable|array',
            'assignments.*.subject_id' => 'required_with:assignments|exists:subjects,id',
            'assignments.*.teacher_id' => 'required_with:assignments|exists:teachers,id',
        ]);

        DB::beginTransaction();
        try {
            $class = new SchoolClass();
            $class->name = $request->name;
            $class->division_id = $request->division_id;
            $class->is_subject_based = $request->is_subject_based;
            $class->teacher_id = $request->is_subject_based ? null : $request->teacher_id;
            $class->description = $request->description;
            $class->save();

            // If subject-based
            if ($request->is_subject_based) {
                if (!$request->has('assignments') || empty($request->assignments)) {
                    DB::rollBack();
                    return response()->json(['message' => 'Assignments required for subject-based class'], 422);
                }

                foreach ($request->assignments as $item) {
                    ClassSubjectTeacher::create([
                        'class_id' => $class->id,
                        'subject_id' => $item['subject_id'],
                        'teacher_id' => $item['teacher_id']
                    ]);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Class created', 'data' => $class->load(['division','teacher','subjects'])], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Show one class
    public function show($id)
    {
        $class = SchoolClass::with(['division', 'teacher', 'subjects'])->find($id);
        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }
        return response()->json($class);
    }

    // Update class
    public function update(Request $request, $id)
    {
        $class = SchoolClass::find($id);
        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        $request->validate([
            'name' => ['sometimes', 'required', Rule::unique('classes', 'name')->ignore($id)],
            'division_id' => 'sometimes|required|exists:divisions,id',
            'is_subject_based' => 'sometimes|required|boolean',
            'teacher_id' => 'nullable|exists:teachers,id',
            'description' => 'nullable|string',
            'assignments' => 'nullable|array',
            'assignments.*.subject_id' => 'required_with:assignments|exists:subjects,id',
            'assignments.*.teacher_id' => 'required_with:assignments|exists:teachers,id',
        ]);

        DB::beginTransaction();
        try {
            $class->update([
                'name' => $request->name ?? $class->name,
                'division_id' => $request->division_id ?? $class->division_id,
                'is_subject_based' => $request->is_subject_based ?? $class->is_subject_based,
                'teacher_id' => isset($request->is_subject_based) && $request->is_subject_based ? null : ($request->teacher_id ?? $class->teacher_id),
                'description' => $request->description ?? $class->description,
            ]);

            if ($request->has('assignments') && $request->is_subject_based) {
                // Delete old and re-add
                ClassSubjectTeacher::where('class_id', $class->id)->delete();

                foreach ($request->assignments as $item) {
                    ClassSubjectTeacher::create([
                        'class_id' => $class->id,
                        'subject_id' => $item['subject_id'],
                        'teacher_id' => $item['teacher_id']
                    ]);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Class updated', 'data' => $class->load(['division','teacher','subjects'])]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Update failed', 'error' => $e->getMessage()], 500);
        }
    }

    // Delete class
    public function destroy($id)
    {
        $class = SchoolClass::find($id);
        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        $class->delete();
        return response()->json(['message' => 'Class deleted successfully']);
    }
}
