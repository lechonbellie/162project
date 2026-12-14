<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Route;
use App\Models\Stop;
use App\Models\StopDistance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Walking distances link a stop to a nearby building (the stop_distances table).
 * Admins manage them from either side: a stop's page ("Nearby buildings") or a
 * building's page ("How to get here"). Edits started from a building page pass
 * from=building so the admin is sent back there afterwards.
 */
class StopDistanceController extends Controller
{
    public function create(Stop $stop)
    {
        $stop->load('route');

        // Only offer buildings this stop doesn't already have a distance for.
        $buildings = Building::whereNotIn('id', $stop->stopDistances()->select('building_id'))
            ->orderBy('building_name')
            ->get();

        return view('stop_distances.create', compact('stop', 'buildings'));
    }

    public function store(Request $request, Stop $stop)
    {
        $stop->stopDistances()->create($this->validateDistance($request, $stop));

        return redirect()->route('stops.show', $stop)
            ->with('success', 'Walking distance added successfully.');
    }

    /**
     * Link a building to a stop, starting from the building's page.
     */
    public function createForBuilding(Building $building)
    {
        // Every route with the stops not yet linked to this building, for a grouped picker.
        $routes = Route::with(['stops' => fn ($query) => $query
            ->whereNotIn('id', $building->stopDistances()->select('stop_id'))
            ->orderBy('stop_order')])
            ->orderBy('route_name')
            ->get()
            ->filter(fn (Route $route) => $route->stops->isNotEmpty());

        return view('stop_distances.create_for_building', compact('building', 'routes'));
    }

    public function storeForBuilding(Request $request, Building $building)
    {
        $validated = $request->validate([
            'stop_id' => [
                'required',
                'integer',
                Rule::exists('stops', 'id'),
                Rule::unique('stop_distances')->where('building_id', $building->id),
            ],
            ...$this->distanceRules(),
        ], [
            'stop_id.unique' => 'That stop already has a walking distance to this building.',
        ], [
            'stop_id' => 'stop',
            ...$this->distanceAttributes(),
        ]);

        $building->stopDistances()->create($validated);

        return redirect()->route('buildings.show', $building)
            ->with('success', 'Walking distance added successfully.');
    }

    public function edit(Request $request, StopDistance $stopDistance)
    {
        $stopDistance->load('stop.route');

        $buildings = Building::whereNotIn(
            'id',
            $stopDistance->stop->stopDistances()
                ->whereKeyNot($stopDistance->id)
                ->select('building_id')
        )->orderBy('building_name')->get();

        $fromBuilding = $this->fromBuilding($request);

        return view('stop_distances.edit', compact('stopDistance', 'buildings', 'fromBuilding'));
    }

    public function update(Request $request, StopDistance $stopDistance)
    {
        $stopDistance->update($this->validateDistance($request, $stopDistance->stop, $stopDistance));

        return $this->redirectBack($request, $stopDistance)
            ->with('success', 'Walking distance updated successfully.');
    }

    public function destroy(Request $request, StopDistance $stopDistance)
    {
        $redirect = $this->redirectBack($request, $stopDistance);

        $stopDistance->delete();

        return $redirect->with('success', 'Walking distance deleted successfully.');
    }

    private function fromBuilding(Request $request): bool
    {
        return $request->input('from') === 'building';
    }

    /**
     * Back to the building page if the admin started there, otherwise the stop page.
     */
    private function redirectBack(Request $request, StopDistance $stopDistance)
    {
        // building_id may just have been changed, so this goes to the building it now points to.
        return $this->fromBuilding($request) && $stopDistance->building
            ? redirect()->route('buildings.show', $stopDistance->building_id)
            : redirect()->route('stops.show', $stopDistance->stop_id);
    }

    private function validateDistance(Request $request, Stop $stop, ?StopDistance $current = null): array
    {
        return $request->validate([
            'building_id' => [
                'required',
                'integer',
                Rule::exists('buildings', 'id')->whereNull('deleted_at'),
                Rule::unique('stop_distances')->where('stop_id', $stop->id)->ignore($current?->id),
            ],
            ...$this->distanceRules(),
        ], [
            'building_id.unique' => 'This stop already has a walking distance for that building.',
        ], [
            'building_id' => 'building',
            ...$this->distanceAttributes(),
        ]);
    }

    private function distanceRules(): array
    {
        return [
            'walking_distance_m' => 'required|numeric|min:0|max:99999999.99',
            'walking_time_minutes' => 'nullable|integer|min:0|max:1440',
        ];
    }

    private function distanceAttributes(): array
    {
        return [
            'walking_distance_m' => 'walking distance',
            'walking_time_minutes' => 'walking time',
        ];
    }
}
