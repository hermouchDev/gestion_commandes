<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('commandes', App\Http\Controllers\CommandeController::class);
    Route::get('commandes/{commande}/add-products', [App\Http\Controllers\CommandeController::class, 'addProducts'])->name('commandes.addProducts');
    Route::post('commandes/{commande}/add-products', [App\Http\Controllers\CommandeController::class, 'storeProducts'])->name('commandes.storeProducts');
    
    Route::get('statistics', [App\Http\Controllers\StatisticController::class, 'index'])->name('statistics.index');
});

require __DIR__.'/auth.php';
