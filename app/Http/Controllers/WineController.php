<?php

namespace App\Http\Controllers;

use App\Models\Wine;
use Illuminate\Http\Request;

class WineController extends Controller
{
    public function index(Request $request)
    {
        $query = Wine::query();

        // By default, exclude archived wines unless specifically requested
        if (!$request->filled('storage')) {
            $query->where('Storage', '!=', 'Archive');
        }

        // Apply filters if they exist
        if ($request->filled('name')) {
            $query->where('Name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('year')) {
            $query->where('Year', $request->year);
        }

        if ($request->filled('kind')) {
            $query->where('Kind', $request->kind);
        }

        if ($request->filled('type')) {
            $query->where('Type', $request->type);
        }

        if ($request->filled('winery')) {
            $query->where('Winery', 'like', '%' . $request->winery . '%');
        }

        if ($request->filled('grape')) {
            $query->where('Grape', 'like', '%' . $request->grape . '%');
        }

        if ($request->filled('region')) {
            $query->where('Region', 'like', '%' . $request->region . '%');
        }

        if ($request->filled('country')) {
            $query->where('Country', 'like', '%' . $request->country . '%');
        }

        if ($request->filled('storage')) {
            $query->where('Storage', $request->storage);
        }

        if ($request->filled('price_min')) {
            $query->where('Price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('Price', '<=', $request->price_max);
        }

        // Handle sorting
        $sortBy = $request->get('sort_by');
        $sortDirection = $request->get('sort_direction', 'asc');
        
        // Validate sort parameters
        $allowedSortFields = ['Name', 'Year', 'Price', 'Quantity', 'Winery', 'Kind', 'Type', 'Storage'];
        $allowedDirections = ['asc', 'desc'];
        
        if ($sortBy && !in_array($sortBy, $allowedSortFields)) {
            $sortBy = null;
        }
        
        if (!in_array($sortDirection, $allowedDirections)) {
            $sortDirection = 'asc';
        }

        // Apply custom sorting logic - Always put Preserve wines at the bottom
        if ($sortBy === 'Storage') {
            // Special handling for Storage sorting
            $query->orderByRaw("CASE 
                WHEN Storage = 'Preserve' THEN 3 
                WHEN Storage = 'Archive' THEN 2 
                ELSE 1 
            END " . ($sortDirection === 'desc' ? 'DESC' : 'ASC'));
        } elseif ($sortBy) {
            // For all other fields, sort by the selected field first, then always put Preserve wines at bottom
            $query->orderByRaw("CASE WHEN Storage = 'Preserve' THEN 1 ELSE 0 END ASC")
                  ->orderBy($sortBy, $sortDirection);
        } else {
            // Default sorting when no sort is specified - Preserve wines at bottom, then by Name
            $query->orderByRaw("CASE WHEN Storage = 'Preserve' THEN 1 ELSE 0 END ASC")
                  ->orderBy('Name', 'asc');
        }
        
        // Add secondary sort by Name if not already sorting by Name
        if ($sortBy && $sortBy !== 'Name') {
            $query->orderBy('Name', 'asc');
        }

        $wines = $query->get();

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
            'Type' => 'nullable|string|in:Standard,Dessert,Sparkling',
            'Region' => 'nullable|string|max:255',
            'Country' => 'nullable|string|max:255',
            'Storage' => 'nullable|string|in:Standard,Preserve,Archive',
            'Comment' => 'nullable|string',
        ]);

        // Set default values for required fields that might be null
        $validated['Type'] = $validated['Type'] ?? 'Standard';
        $validated['Storage'] = $validated['Storage'] ?? 'Standard';

        $wine = Wine::create($validated);

        return redirect()->route('wines.index')
            ->with('success', 'Wine created successfully.');
    }

    public function updateQuantity(Request $request, Wine $wine)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0'
        ]);

        if ($request->quantity == 0) {
            $wine->delete();
            return response()->json([
                'success' => true,
                'deleted' => true
            ]);
        }

        $wine->update([
            'Quantity' => $request->quantity
        ]);

        return response()->json([
            'success' => true,
            'quantity' => $wine->Quantity,
            'deleted' => false
        ]);
    }

    public function show(Wine $wine)
    {
        return view('wines.show', compact('wine'));
    }

    public function edit(Wine $wine)
    {
        return view('wines.edit', compact('wine'));
    }

    public function update(Request $request, Wine $wine)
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

        $wine->update($validated);

        if ($request->wantsJson()) {
            return response()->json($wine);
        }

        return redirect()->route('wines.show', $wine)
            ->with('success', 'Wine updated successfully.');
    }
} 