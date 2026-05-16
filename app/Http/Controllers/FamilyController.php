<?php

namespace App\Http\Controllers;

use App\Models\Family;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Family::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:45|unique:families',
            'name_jp' => 'nullable|string|max:45',
            'name_jp_reading' => 'nullable|string|max:45',
        ]);

        $family = Family::create($validated);
        return response()->json($family, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $family = Family::findOrFail($id);
        return response()->json($family);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $family = Family::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'string|max:45|unique:families,name,' . $id,
            'name_jp' => 'nullable|string|max:45',
            'name_jp_reading' => 'nullable|string|max:45',
        ]);

        $family->update($validated);
        return response()->json($family);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $family = Family::findOrFail($id);
        $family->delete();
        return response()->json(null, 204);
    }
}
