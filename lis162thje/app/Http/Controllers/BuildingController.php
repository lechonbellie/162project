<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Building;

class BuildingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $buildings = Building::query()
            ->when($search !== '', fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('building_name', 'like', "%{$search}%")
                    ->orWhere('building_type', 'like', "%{$search}%")
            ))
            ->orderBy('building_name')
            ->get();

        // Searching for a specific building jumps straight to its page.
        if ($search !== '' && $buildings->count() === 1) {
            return redirect()->route('buildings.show', $buildings->first());
        }

        $buildingNames = Building::orderBy('building_name')->pluck('building_name');

        return view('buildings.index', compact('buildings', 'search', 'buildingNames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buildings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_name' => 'required|string|max:150',
            'building_type' => 'nullable|string|max:50',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string',
    ]);

        Building::create($validated);

        return redirect()->route('buildings.index')
            ->with('success', 'Building added successfully!');
    }

    /**
     * Public: a building and the stops you can walk to it from, nearest first.
     */
    public function show(Building $building)
    {
        $building->load([
            'stopDistances' => fn ($query) => $query
                ->with('stop.route')
                ->orderBy('walking_distance_m'),
        ]);

        return view('buildings.show', compact('building'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $building = Building::query()->findOrFail($id);

        return view('buildings.edit', compact('building'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'building_name' => 'required|string|max:150',
            'building_type' => 'nullable|string|max:50',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string',
        ]);

        $building = Building::query()->findOrFail($id);

        $building->update($validated);

        return redirect()->route('buildings.index')
            ->with('success', 'Building updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $building = Building::query()->findOrFail($id);

        $building->delete();

        return redirect()->route('buildings.index')
            ->with('success', 'Building deleted successfully!');

    }
}
