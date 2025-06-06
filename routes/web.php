<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WineController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('wines.index');
    }
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/wines', [WineController::class, 'index'])->name('wines.index');
    Route::get('/wines/create', [WineController::class, 'create'])->name('wines.create');
    Route::post('/wines', [WineController::class, 'store'])->name('wines.store');
    Route::patch('/wines/{wine}/quantity', [WineController::class, 'updateQuantity'])->name('wines.quantity');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
