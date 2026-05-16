<?php

namespace App\Http\Controllers;

use App\Models\Set;
use Illuminate\Http\Request;

class SetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Set::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'set_code' => 'required|string|max:45|unique:sets',
            'set_name' => 'required|string|max:100',
            'set_name_jp' => 'nullable|string|max:100',
            'block' => 'nullable|string|max:10',
        ]);

        $set = Set::create($validated);
        return response()->json($set, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $set = Set::with('cards')->findOrFail($id);
        return response()->json($set);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $set = Set::findOrFail($id);
        
        $validated = $request->validate([
            'set_code' => 'string|max:45|unique:sets,set_code,' . $id,
            'set_name' => 'string|max:100',
            'set_name_jp' => 'nullable|string|max:100',
            'block' => 'nullable|string|max:10',
        ]);

        $set->update($validated);
        return response()->json($set);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $set = Set::findOrFail($id);
        $set->delete();
        return response()->json(null, 204);
    }
}
