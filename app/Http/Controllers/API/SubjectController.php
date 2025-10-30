<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        return response()->json(Subject::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:subjects,name',
            'description' => 'nullable|string',
        ]);
        $subject = Subject::create($data);
        return response()->json($subject, 201);
    }

    public function show($id)
    {
        $sub = Subject::find($id);
        if (!$sub) return response()->json(['message' => 'Not found'], 404);
        return response()->json($sub);
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::find($id);
        if (!$subject){
            return response()->json(['message' => 'Not found'], 404);
        }

        $data = $request->validate([
            'name' => "sometimes|required|string|unique:subjects,name,$id", 'description' => 'nullable|string'
        ]);

        $subject->update($data);
        return response()->json($subject);
    }

    public function destroy($id)
    {
        $subject = Subject::find($id);
        if (!$subject){
            return response()->json(['message' => 'Not found'], 404);
        }

        $subject->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
