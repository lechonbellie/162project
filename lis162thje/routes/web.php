<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\StopController;
use App\Http\Controllers\StopDistanceController;
use Illuminate\Support\Facades\Route;

// Public home page; logged-in users are sent to their dashboard.
Route::get('/', [DashboardController::class, 'home'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Admin only: add, edit and delete buildings, routes, stops and walking distances.
// Registered before the public routes so /routes/create isn't read as /routes/{route}.
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('buildings', BuildingController::class)->except(['index', 'show']);
    Route::resource('routes', RouteController::class)->except(['index', 'show']);

    // Stops are added from their route: /routes/{route}/stops/create, then /stops/{stop}/edit.
    Route::resource('routes.stops', StopController::class)->shallow()->except(['index', 'show']);

    // Walking distances are added from their stop: /stops/{stop}/stop-distances/create,
    // or from their building: /buildings/{building}/stop-distances/create.
    Route::resource('stops.stop-distances', StopDistanceController::class)->shallow()->except(['index', 'show']);
    Route::get('buildings/{building}/stop-distances/create', [StopDistanceController::class, 'createForBuilding'])
        ->name('buildings.stop-distances.create');
    Route::post('buildings/{building}/stop-distances', [StopDistanceController::class, 'storeForBuilding'])
        ->name('buildings.stop-distances.store');
});

// Public, read-only: anyone (guests included) can browse.
Route::resource('buildings', BuildingController::class)->only(['index', 'show']);
Route::resource('routes', RouteController::class)->only(['index', 'show']);
Route::resource('stops', StopController::class)->only(['show']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
