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