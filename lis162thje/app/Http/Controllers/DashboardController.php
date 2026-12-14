<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Route;
use App\Models\Stop;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Public home page. Logged-in users go to their dashboard instead.
     */
    public function home(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('dashboard');
        }

        return view('home', $this->overview());
    }

    /**
     * Dashboard: building search, totals and routes for everyone,
     * plus a "needs attention" list for admins.
     */
    public function dashboard(Request $request)
    {
        $data = $this->overview();

        if ($request->user()->can('admin')) {
            $data['attention'] = $this->attention();
        }

        return view('dashboard', $data);
    }

    private function overview(): array
    {
        return [
            'buildingNames' => Building::orderBy('building_name')->pluck('building_name'),
            'stats' => [
                'buildings' => Building::count(),
                'routes' => Route::count(),
                'stops' => Stop::count(),
            ],
            'routes' => Route::with('stops')->orderBy('route_name')->get(),
        ];
    }

    /**
     * Gaps in the data that admins should fill in.
     */
    private function attention(): array
    {
        $missingCoordinates = fn ($query) => $query->whereNull('latitude')->orWhereNull('longitude');

        return [
            // No stop has a walking distance to these, so "How to get here" is empty.
            'unreachableBuildings' => Building::doesntHave('stopDistances')
                ->orderBy('building_name')
                ->get(),

            // Stops with no (non-deleted) nearby buildings recorded.
            'stopsWithoutBuildings' => Stop::whereDoesntHave('stopDistances', fn ($query) => $query->whereHas('building'))
                ->with('route')
                ->orderBy('stop_name')
                ->get(),

            'routesWithoutStops' => Route::doesntHave('stops')
                ->orderBy('route_name')
                ->get(),

            'buildingsMissingCoordinates' => Building::where($missingCoordinates)->count(),
            'stopsMissingCoordinates' => Stop::where($missingCoordinates)->count(),
        ];
    }
}
