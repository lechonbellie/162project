<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin only: add, edit and delete buildings and routes.
// Registered before the public routes so /routes/create isn't read as /routes/{route}.
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('buildings', BuildingController::class)->except(['index', 'show']);
    Route::resource('routes', RouteController::class)->except(['index', 'show']);
});

// Public, read-only: anyone (guests included) can browse buildings and routes.
Route::resource('buildings', BuildingController::class)->only(['index']);
Route::resource('routes', RouteController::class)->only(['index', 'show']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
