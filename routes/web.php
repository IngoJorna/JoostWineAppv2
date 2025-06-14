<?php

use App\Http\Controllers\PresetFilterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WineController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('wines.index');
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/wines', [WineController::class, 'index'])->name('wines.index');
    Route::get('/wines/create', [WineController::class, 'create'])->name('wines.create');
    Route::post('/wines', [WineController::class, 'store'])->name('wines.store');
    Route::get('/wines/{wine}', [WineController::class, 'show'])->name('wines.show');
    Route::get('/wines/{wine}/edit', [WineController::class, 'edit'])->name('wines.edit');
    Route::match(['put', 'post'], '/wines/{wine}', [WineController::class, 'update'])->name('wines.update');
    Route::patch('/wines/{wine}/quantity', [WineController::class, 'updateQuantity'])->name('wines.quantity');
    
    // Preset Filters
    Route::get('/preset-filters', [PresetFilterController::class, 'index'])->name('preset-filters.index');
    Route::post('/preset-filters', [PresetFilterController::class, 'store'])->name('preset-filters.store');
    Route::put('/preset-filters/{presetFilter}', [PresetFilterController::class, 'update'])->name('preset-filters.update');
    Route::delete('/preset-filters/{presetFilter}', [PresetFilterController::class, 'destroy'])->name('preset-filters.destroy');
    Route::patch('/preset-filters/{presetFilter}/default', [PresetFilterController::class, 'setDefault'])->name('preset-filters.set-default');
    Route::delete('/preset-filters-default', [PresetFilterController::class, 'clearDefault'])->name('preset-filters.clear-default');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
