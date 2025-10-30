<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        return response()->json(Teacher::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $teacher = Teacher::create($data);
        return response()->json($teacher, 201);
    }

    public function show($id)
    {
        $t = Teacher::find($id);
        if (!$t) return response()->json(['message' => 'Not found'], 404);
        return response()->json($t);
    }

    public function update(Request $request, $id)
    {
        $t = Teacher::find($id);
        if (!$t) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string',
            'description' => 'nullable|string'
        ]);

        $t->update($data);
        return response()->json($t);
    }

    public function destroy($id)
    {
        $t = Teacher::find($id);
        if (!$t) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $t->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
