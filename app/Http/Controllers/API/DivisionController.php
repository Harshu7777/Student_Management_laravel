<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Division;

class DivisionController extends Controller
{
    public function index()
    {
        return response()->json(Division::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:divisions,name',
            'description' => 'nullable|string',
        ]);

        $division = Division::create($data);
        return response()->json($division, 201);
    }

    public function show($id)
    {
        $division = Division::find($id);
        if(!$division) return response()->json(['message'=>'Not found'],404);
        return response()->json($division);
    }

    public function update(Request $request, $id)
    {
        $division = Division::find($id);
        if(!$division) return response()->json(['message'=>'Not found'],404);

        $data = $request->validate([
            'name' => "sometimes|required|string|unique:divisions,name,$id",
            'description' => 'nullable|string',
        ]);

        $division->update($data);
        return response()->json($division);
    }

    public function destroy($id)
    {
        $division = Division::find($id);
        if(!$division) return response()->json(['message'=>'Not found'],404);
        $division->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
