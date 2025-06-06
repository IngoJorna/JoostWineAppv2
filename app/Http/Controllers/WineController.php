<?php

namespace App\Http\Controllers;

use App\Models\Wine;
use Illuminate\Http\Request;

class WineController extends Controller
{
    public function index()
    {
        $wines = Wine::all();
        return view('wines.index', compact('wines'));
    }

    public function create()
    {
        return view('wines.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'Year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'Quantity' => 'required|integer|min:0',
            'Kind' => 'required|string|in:Red,White,Rose',
            'Winery' => 'nullable|string|max:255',
            'Grape' => 'nullable|string|max:255',
            'Price' => 'nullable|numeric|min:0',
            'Shop' => 'nullable|string|max:255',
            'Qualification' => 'nullable|string|max:255',
            'Type' => 'nullable|string|in:Standard,Dessert,Port,Sparkling',
            'Size' => 'nullable|string|max:255',
            'ShelfLifeStart' => 'nullable|date',
            'ShelfLifeEnd' => 'nullable|date|after_or_equal:ShelfLifeStart',
            'Region' => 'nullable|string|max:255',
            'Country' => 'nullable|string|max:255',
            'Storage' => 'nullable|string|in:Standard,Preserve,Archive',
            'Comment' => 'nullable|string',
        ]);

        $wine = Wine::create($validated);

        return redirect()->route('wines.index')
            ->with('success', 'Wine added successfully.');
    }

    public function updateQuantity(Request $request, Wine $wine)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0'
        ]);

        $wine->update([
            'Quantity' => $request->quantity
        ]);

        return response()->json([
            'success' => true,
            'quantity' => $wine->Quantity
        ]);
    }
} 