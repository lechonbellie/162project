<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Stop;
use App\Models\StopDistance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Walking distances link a stop to a nearby building (the stop_distances table).
 * They are always managed from the stop's page.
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

    public function edit(StopDistance $stopDistance)
    {
        $stopDistance->load('stop.route');

        $buildings = Building::whereNotIn(
            'id',
            $stopDistance->stop->stopDistances()
                ->whereKeyNot($stopDistance->id)
                ->select('building_id')
        )->orderBy('building_name')->get();

        return view('stop_distances.edit', compact('stopDistance', 'buildings'));
    }

    public function update(Request $request, StopDistance $stopDistance)
    {
        $stopDistance->update($this->validateDistance($request, $stopDistance->stop, $stopDistance));

        return redirect()->route('stops.show', $stopDistance->stop)
            ->with('success', 'Walking distance updated successfully.');
    }

    public function destroy(StopDistance $stopDistance)
    {
        $stop = $stopDistance->stop;

        $stopDistance->delete();

        return redirect()->route('stops.show', $stop)
            ->with('success', 'Walking distance deleted successfully.');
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
            'walking_distance_m' => 'required|numeric|min:0|max:99999999.99',
            'walking_time_minutes' => 'nullable|integer|min:0|max:1440',
        ], [
            'building_id.unique' => 'This stop already has a walking distance for that building.',
        ], [
            'building_id' => 'building',
            'walking_distance_m' => 'walking distance',
            'walking_time_minutes' => 'walking time',
        ]);
    }
}
