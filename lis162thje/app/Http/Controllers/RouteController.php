<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::with('stops')->latest()->get();

        return view('routes.index', compact('routes'));
    }

    public function create()
    {
        return view('routes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'route_name' => 'required|string|max:100',
            'route_type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        Route::create($validated);

        return redirect()->route('routes.index')
            ->with('success', 'Route created successfully.');
    }

    public function show(Route $route)
    {
        $this->loadStopsWithNearbyBuildings($route);

        return view('routes.show', compact('route'));
    }

    public function edit(Route $route)
    {
        $this->loadStopsWithNearbyBuildings($route);

        return view('routes.edit', compact('route'));
    }

    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
            'route_name' => 'required|string|max:100',
            'route_type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        $route->update($validated);

        return redirect()->route('routes.index')
            ->with('success', 'Route updated successfully.');
    }

    public function destroy(Route $route)
    {
        if ($route->stops()->exists()) {
            return redirect()->route('routes.show', $route)
                ->with('error', 'Delete this route\'s stops before deleting the route.');
        }

        $route->delete();

        return redirect()->route('routes.index')
            ->with('success', 'Route deleted successfully.');
    }

    /**
     * Each stop with the buildings you can walk to from it (stop_distances), nearest first.
     */
    private function loadStopsWithNearbyBuildings(Route $route): void
    {
        $route->load([
            'stops.stopDistances' => fn ($query) => $query
                ->whereHas('building')
                ->with('building')
                ->orderBy('walking_distance_m'),
        ]);
    }
}
