<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Route;
use App\Models\Stop;
use App\Models\StopDistance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StopDistanceTest extends TestCase
{
    use RefreshDatabase;

    private Route $route;

    private Stop $stop;

    private Building $building;

    protected function setUp(): void
    {
        parent::setUp();

        $this->route = Route::create(['route_name' => 'Ikot', 'route_type' => 'Jeepney']);
        $this->stop = $this->route->stops()->create(['stop_name' => 'Main Gate', 'stop_order' => 1]);
        $this->building = Building::create(['building_name' => 'Main Library']);
    }

    public function test_admin_can_add_a_walking_distance(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get("/stops/{$this->stop->id}/stop-distances/create")
            ->assertOk()
            ->assertSee('Main Library');

        $this->actingAs($admin)
            ->post("/stops/{$this->stop->id}/stop-distances", [
                'building_id' => $this->building->id,
                'walking_distance_m' => '250.75',
                'walking_time_minutes' => '4',
            ])
            ->assertRedirect("/stops/{$this->stop->id}")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stop_distances', [
            'stop_id' => $this->stop->id,
            'building_id' => $this->building->id,
            'walking_time_minutes' => 4,
        ]);
    }

    public function test_walking_time_is_optional(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post("/stops/{$this->stop->id}/stop-distances", [
                'building_id' => $this->building->id,
                'walking_distance_m' => '90',
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull(StopDistance::first()->walking_time_minutes);
    }

    public function test_a_stop_can_only_have_one_distance_per_building(): void
    {
        $this->stop->stopDistances()->create(['building_id' => $this->building->id, 'walking_distance_m' => 100]);
        $admin = User::factory()->admin()->create();

        // The building is no longer offered on the add form...
        $this->actingAs($admin)
            ->get("/stops/{$this->stop->id}/stop-distances/create")
            ->assertOk()
            ->assertSee('Every building already has a walking distance from this stop.');

        // ...and posting it anyway is rejected with a clear message.
        $this->actingAs($admin)
            ->post("/stops/{$this->stop->id}/stop-distances", [
                'building_id' => $this->building->id,
                'walking_distance_m' => '50',
            ])
            ->assertSessionHasErrors(['building_id' => 'This stop already has a walking distance for that building.']);

        $this->assertSame(1, StopDistance::count());
    }

    public function test_validation_rejects_bad_values_and_deleted_buildings(): void
    {
        $this->building->delete();

        $this->actingAs(User::factory()->admin()->create())
            ->post("/stops/{$this->stop->id}/stop-distances", [
                'building_id' => $this->building->id,
                'walking_distance_m' => '-5',
                'walking_time_minutes' => '2.5',
            ])
            ->assertSessionHasErrors(['building_id', 'walking_distance_m', 'walking_time_minutes']);
    }

    public function test_admin_can_edit_and_delete_a_walking_distance(): void
    {
        $admin = User::factory()->admin()->create();
        $distance = $this->stop->stopDistances()->create(['building_id' => $this->building->id, 'walking_distance_m' => 100]);

        $this->actingAs($admin)
            ->get("/stop-distances/{$distance->id}/edit")
            ->assertOk()
            ->assertSee('Main Library');

        // Keeping the same building must not trip the one-per-building rule.
        $this->actingAs($admin)
            ->put("/stop-distances/{$distance->id}", [
                'building_id' => $this->building->id,
                'walking_distance_m' => '150',
                'walking_time_minutes' => '3',
            ])
            ->assertRedirect("/stops/{$this->stop->id}")
            ->assertSessionHasNoErrors();

        $this->assertEquals(150, (float) $distance->fresh()->walking_distance_m);

        $this->actingAs($admin)
            ->delete("/stop-distances/{$distance->id}")
            ->assertRedirect("/stops/{$this->stop->id}");

        $this->assertModelMissing($distance);
    }

    public function test_building_page_shows_how_to_get_there_nearest_first(): void
    {
        $other = Route::create(['route_name' => 'Toki', 'route_type' => 'Shuttle']);
        $farStop = $other->stops()->create(['stop_name' => 'Far Stop', 'stop_order' => 1]);
        $farStop->stopDistances()->create(['building_id' => $this->building->id, 'walking_distance_m' => 500, 'walking_time_minutes' => 7]);
        $this->stop->stopDistances()->create(['building_id' => $this->building->id, 'walking_distance_m' => 200, 'walking_time_minutes' => 3]);

        $this->get("/buildings/{$this->building->id}")
            ->assertOk()
            ->assertSee('How to get here')
            ->assertSeeInOrder(['Main Gate', 'Ikot', '200 m', '3 min', 'Far Stop', 'Toki', '500 m', '7 min'])
            ->assertDontSee('Edit Building');
    }

    public function test_normal_users_cannot_change_walking_distances(): void
    {
        $user = User::factory()->create();
        $distance = $this->stop->stopDistances()->create(['building_id' => $this->building->id, 'walking_distance_m' => 100]);

        $this->actingAs($user)->get("/stops/{$this->stop->id}/stop-distances/create")->assertForbidden();
        $this->actingAs($user)->post("/stops/{$this->stop->id}/stop-distances", [
            'building_id' => $this->building->id, 'walking_distance_m' => 1,
        ])->assertForbidden();
        $this->actingAs($user)->get("/stop-distances/{$distance->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/stop-distances/{$distance->id}", [
            'building_id' => $this->building->id, 'walking_distance_m' => 1,
        ])->assertForbidden();
        $this->actingAs($user)->delete("/stop-distances/{$distance->id}")->assertForbidden();

        $this->assertEquals(100, (float) $distance->fresh()->walking_distance_m);
    }

    public function test_admin_can_link_a_stop_from_the_building_page(): void
    {
        $admin = User::factory()->admin()->create();
        $other = Route::create(['route_name' => 'Toki', 'route_type' => 'Shuttle']);
        $linked = $other->stops()->create(['stop_name' => 'Already Linked', 'stop_order' => 1]);
        $linked->stopDistances()->create(['building_id' => $this->building->id, 'walking_distance_m' => 300]);

        $this->actingAs($admin)
            ->get("/buildings/{$this->building->id}")
            ->assertOk()
            ->assertSee('+ Add nearby stop')
            ->assertSee("/stop-distances/{$linked->stopDistances->first()->id}/edit?from=building", false);

        // Stops are grouped by route, and ones already linked are not offered.
        $this->actingAs($admin)
            ->get("/buildings/{$this->building->id}/stop-distances/create")
            ->assertOk()
            ->assertSee('Ikot')
            ->assertSee('Main Gate')
            ->assertDontSee('Already Linked');

        $this->actingAs($admin)
            ->post("/buildings/{$this->building->id}/stop-distances", [
                'stop_id' => $this->stop->id,
                'walking_distance_m' => '120',
                'walking_time_minutes' => '2',
            ])
            ->assertRedirect("/buildings/{$this->building->id}")
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('stop_distances', [
            'stop_id' => $this->stop->id,
            'building_id' => $this->building->id,
            'walking_time_minutes' => 2,
        ]);

        // Linking the same stop twice is rejected.
        $this->actingAs($admin)
            ->post("/buildings/{$this->building->id}/stop-distances", [
                'stop_id' => $this->stop->id,
                'walking_distance_m' => '50',
            ])
            ->assertSessionHasErrors(['stop_id' => 'That stop already has a walking distance to this building.']);
    }

    public function test_edits_started_from_the_building_page_return_there(): void
    {
        $admin = User::factory()->admin()->create();
        $distance = $this->stop->stopDistances()->create(['building_id' => $this->building->id, 'walking_distance_m' => 100]);

        $this->actingAs($admin)
            ->get("/stop-distances/{$distance->id}/edit?from=building")
            ->assertOk()
            ->assertSee('name="from" value="building"', false);

        $this->actingAs($admin)
            ->put("/stop-distances/{$distance->id}", [
                'building_id' => $this->building->id,
                'walking_distance_m' => '80',
                'from' => 'building',
            ])
            ->assertRedirect("/buildings/{$this->building->id}");

        $this->actingAs($admin)
            ->delete("/stop-distances/{$distance->id}", ['from' => 'building'])
            ->assertRedirect("/buildings/{$this->building->id}");

        $this->assertModelMissing($distance);
    }

    public function test_normal_users_cannot_link_stops_from_a_building(): void
    {
        $user = User::factory()->create();

        $this->get("/buildings/{$this->building->id}")->assertDontSee('+ Add nearby stop');
        $this->actingAs($user)->get("/buildings/{$this->building->id}/stop-distances/create")->assertForbidden();
        $this->actingAs($user)->post("/buildings/{$this->building->id}/stop-distances", [
            'stop_id' => $this->stop->id, 'walking_distance_m' => 1,
        ])->assertForbidden();

        $this->assertSame(0, StopDistance::count());
    }
}
