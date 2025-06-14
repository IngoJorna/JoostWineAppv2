<?php

namespace App\Http\Controllers;

use App\Models\PresetFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresetFilterController extends Controller
{
    public function index()
    {
        $presets = Auth::user()->presetFilters()->orderBy('name')->get();
        return response()->json($presets);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'filters' => 'required|array'
        ]);

        $preset = Auth::user()->presetFilters()->create([
            'name' => $request->name,
            'filters' => $request->filters,
            'is_default' => $request->boolean('is_default', false)
        ]);

        // If this is set as default, unset other defaults
        if ($preset->is_default) {
            Auth::user()->presetFilters()
                ->where('id', '!=', $preset->id)
                ->update(['is_default' => false]);
        }

        return response()->json($preset);
    }

    public function update(Request $request, PresetFilter $presetFilter)
    {
        // Ensure user owns this preset
        if ($presetFilter->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'filters' => 'required|array'
        ]);

        $presetFilter->update([
            'name' => $request->name,
            'filters' => $request->filters
        ]);

        return response()->json($presetFilter);
    }

    public function destroy(PresetFilter $presetFilter)
    {
        // Ensure user owns this preset
        if ($presetFilter->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $presetFilter->delete();

        return response()->json(['success' => true]);
    }

    public function setDefault(PresetFilter $presetFilter)
    {
        // Ensure user owns this preset
        if ($presetFilter->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Unset all other defaults for this user
        Auth::user()->presetFilters()->update(['is_default' => false]);

        // Set this one as default
        $presetFilter->update(['is_default' => true]);

        return response()->json($presetFilter);
    }

    public function clearDefault()
    {
        Auth::user()->presetFilters()->update(['is_default' => false]);
        return response()->json(['success' => true]);
    }
}
