<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cacheKey = 'cards_index_' . md5($request->fullUrl());

        return cache()->remember($cacheKey, now()->addHours(24), function () use ($request) {
            $query = Card::query();

            if ($request->filled('name')) {
                $query->where(function ($q) use ($request) { 
                    $q->where('name_oracle', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('name_en', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('name_jp', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('name_jp_reading', 'like', '%' . $request->input('name') . '%');
                });
            }

            if ($request->filled('color')) {
                $query->where('color', $request->input('color'));
            }

            if ($request->filled('type')) {
                $query->where('type', $request->input('type'));
            }

            if ($request->filled('cost')) {
                $query->where('cost', $request->input('cost'));
            }

            if ($request->filled('effect')) {
                $query->where('effect_raw', 'like', '%' . $request->input('effect') . '%');
            }

            return $query->with('sets')->paginate(20);
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_code' => 'required|string|max:20|unique:cards',
            'name_oracle' => 'required|string|max:200',
            'name_en' => 'required|string|max:200',
            'name_jp' => 'nullable|string|max:60',
            'name_jp_reading' => 'nullable|string|max:100',
            'type' => 'nullable|in:spirit,nexus,magic,brave,ultimate,otherworld',
            'color' => 'nullable|string|max:10',
            'is_revival' => 'boolean',
            'is_contract' => 'boolean',
            'cost' => 'nullable|integer|max:255',
            'reduction' => 'nullable|string|max:10',
            'effect_raw' => 'nullable|string',
            'effect_raw_jp' => 'nullable|string',
            'symbols' => 'nullable|string|max:10',
            'extra' => 'nullable|string',
            'need_review' => 'boolean',
        ]);

        $card = Card::create($validated);
        return response()->json($card, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $card = Card::with('sets', 'levels', 'families', 'legality')->findOrFail($id);
        return response()->json($card);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $card = Card::findOrFail($id);
        
        $validated = $request->validate([
            'card_code' => 'string|max:20|unique:cards,card_code,' . $id,
            'name_oracle' => 'string|max:200',
            'name_en' => 'string|max:200',
            'name_jp' => 'nullable|string|max:60',
            'name_jp_reading' => 'nullable|string|max:100',
            'type' => 'nullable|in:spirit,nexus,magic,brave,ultimate,otherworld',
            'color' => 'nullable|string|max:10',
            'is_revival' => 'boolean',
            'is_contract' => 'boolean',
            'cost' => 'nullable|integer|max:255',
            'reduction' => 'nullable|string|max:10',
            'effect_raw' => 'nullable|string',
            'effect_raw_jp' => 'nullable|string',
            'symbols' => 'nullable|string|max:10',
            'extra' => 'nullable|string',
            'need_review' => 'boolean',
        ]);

        $card->update($validated);
        return response()->json($card);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $card = Card::findOrFail($id);
        $card->delete();
        return response()->json(null, 204);
    }
}
