<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Stop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StopController extends Controller
{
    /**
     * Public: a stop, its route, and the buildings within walking distance (nearest first).
     */
    public function show(Stop $stop)
    {
        $stop->load([
            'route',
            'stopDistances' => fn ($query) => $query
                ->whereHas('building')
                ->with('building')
                ->orderBy('walking_distance_m'),
        ]);

        return view('stops.show', compact('stop'));
    }

    public function create(Route $route)
    {
        $nextOrder = ($route->stops()->max('stop_order') ?? 0) + 1;

        return view('stops.create', compact('route', 'nextOrder'));
    }

    public function store(Request $request, Route $route)
    {
        $stop = $route->stops()->create($this->validateStop($request));

        // Next step: link the buildings riders can walk to from this stop.
        return redirect()->route('stops.show', $stop)
            ->with('success', 'Stop added. Now add the buildings within walking distance of it.');
    }

    public function edit(Stop $stop)
    {
        $stop->load('route');

        return view('stops.edit', compact('stop'));
    }

    public function update(Request $request, Stop $stop)
    {
        $stop->update($this->validateStop($request));

        return redirect()->route('stops.show', $stop)
            ->with('success', 'Stop updated successfully.');
    }

    /**
     * Deleting a stop also removes its walking distances, which mean nothing without the stop.
     */
    public function destroy(Stop $stop)
    {
        $route = $stop->route;

        DB::transaction(function () use ($stop) {
            $stop->stopDistances()->delete();
            $stop->delete();
        });

        return redirect()->route('routes.show', $route)
            ->with('success', 'Stop deleted successfully.');
    }

    private function validateStop(Request $request): array
    {
        return $request->validate([
            'stop_name' => 'required|string|max:150',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location_description' => 'nullable|string|max:255',
            'stop_order' => 'required|integer|min:1',
        ]);
    }
}
