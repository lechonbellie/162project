<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Route;
use App\Models\Stop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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
        // New stops go at the end by default; choosing an earlier number shifts the rest down.
        $nextOrder = $route->stops()->count() + 1;
        $maxOrder = $nextOrder;

        $buildings = $this->buildingOptions();

        return view('stops.create', compact('route', 'nextOrder', 'maxOrder', 'buildings'));
    }

    public function store(Request $request, Route $route)
    {
        [$fields, $distances] = $this->validateStop($request);

        $stop = DB::transaction(function () use ($route, $fields, $distances) {
            $stop = $route->stops()->create($fields);
            $this->placeStop($stop, $fields['stop_order']);
            $this->syncDistances($stop, $distances);

            return $stop;
        });

        return redirect()->route('stops.show', $stop)
            ->with('success', 'Stop added successfully.');
    }

    public function edit(Stop $stop)
    {
        $stop->load([
            'route',
            'stopDistances' => fn ($query) => $query
                ->whereHas('building')
                ->orderBy('walking_distance_m'),
        ]);

        $buildings = $this->buildingOptions();
        $maxOrder = $stop->route->stops()->count();

        return view('stops.edit', compact('stop', 'buildings', 'maxOrder'));
    }

    public function update(Request $request, Stop $stop)
    {
        [$fields, $distances] = $this->validateStop($request);

        DB::transaction(function () use ($stop, $fields, $distances) {
            $stop->update($fields);
            $this->placeStop($stop, $fields['stop_order']);
            $this->syncDistances($stop, $distances);
        });

        return redirect()->route('stops.show', $stop)
            ->with('success', 'Stop updated successfully.');
    }

    /**
     * Deleting a stop also removes its walking distances, which mean nothing without the stop.
     */
    public function destroy(Stop $stop)
    {
        $route = $stop->route;

        DB::transaction(function () use ($stop, $route) {
            $stop->stopDistances()->delete();
            $stop->delete();

            // Close the gap: the stops after it move up one.
            $this->renumber($route->stops()->get());
        });

        return redirect()->route('routes.show', $route)
            ->with('success', 'Stop deleted successfully.');
    }

    /**
     * Put $stop at $position on its route and renumber the route's stops 1, 2, 3, ...
     * Stops at or after that position shift down one; a number past the end puts it last.
     */
    private function placeStop(Stop $stop, int $position): void
    {
        $others = Stop::where('route_id', $stop->route_id)
            ->whereKeyNot($stop->id)
            ->orderBy('stop_order')
            ->orderBy('id')
            ->get();

        $position = max(1, min($position, $others->count() + 1));
        $others->splice($position - 1, 0, [$stop]);

        $this->renumber($others);
    }

    /**
     * Number the given stops 1..n in the order given, saving only the ones that changed.
     */
    private function renumber($stops): void
    {
        foreach ($stops->values() as $index => $stop) {
            if ((int) $stop->stop_order !== $index + 1) {
                $stop->update(['stop_order' => $index + 1]);
            }
        }
    }

    private function buildingOptions()
    {
        return Building::orderBy('building_name')->get(['id', 'building_name']);
    }

    /**
     * Validates the stop's own fields and its walkable buildings ("distances" rows).
     * Rows left completely blank are ignored, so an unused empty row doesn't block saving.
     *
     * @return array{0: array, 1: array} [stop fields, distance rows]
     */
    private function validateStop(Request $request): array
    {
        $rows = collect($request->input('distances', []))
            ->filter(fn ($row) => is_array($row) && collect($row)->filter(fn ($v) => filled($v))->isNotEmpty())
            ->all();
        $request->merge(['distances' => $rows]);

        $validated = $request->validate([
            'stop_name' => 'required|string|max:150',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location_description' => 'nullable|string|max:255',
            'stop_order' => 'required|integer|min:1',
            'distances' => 'array',
            'distances.*.building_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('buildings', 'id')->whereNull('deleted_at'),
            ],
            'distances.*.walking_distance_m' => 'required|numeric|min:0|max:99999999.99',
            'distances.*.walking_time_minutes' => 'nullable|integer|min:0|max:1440',
        ], [
            'distances.*.building_id.required' => 'Choose a building.',
            'distances.*.building_id.distinct' => 'This building is listed more than once.',
        ], [
            'distances.*.building_id' => 'building',
            'distances.*.walking_distance_m' => 'walking distance',
            'distances.*.walking_time_minutes' => 'walking time',
        ]);

        $distances = $validated['distances'] ?? [];
        unset($validated['distances']);

        return [$validated, $distances];
    }

    /**
     * Make the stop's walking distances match the submitted rows: update or add each listed
     * building and remove the ones taken off the list. Distances to soft-deleted buildings are
     * hidden from the form, so they are left alone (they come back if the building is restored).
     */
    private function syncDistances(Stop $stop, array $rows): void
    {
        $buildingIds = array_map(fn ($row) => (int) $row['building_id'], $rows);

        $stop->stopDistances()
            ->whereHas('building')
            ->whereNotIn('building_id', $buildingIds)
            ->delete();

        foreach ($rows as $row) {
            $stop->stopDistances()->updateOrCreate(
                ['building_id' => (int) $row['building_id']],
                [
                    'walking_distance_m' => $row['walking_distance_m'],
                    'walking_time_minutes' => filled($row['walking_time_minutes'] ?? null) ? (int) $row['walking_time_minutes'] : null,
                ],
            );
        }
    }
}
