<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Route;
use App\Models\Stop;
use App\Models\StopDistance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StopTest extends TestCase
{
    use RefreshDatabase;

    private Route $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->route = Route::create(['route_name' => 'Ikot', 'route_type' => 'Jeepney']);
    }

    private function makeStop(array $overrides = []): Stop
    {
        return $this->route->stops()->create(array_merge([
            'stop_name' => 'Main Gate',
            'stop_order' => 1,
            'location_description' => 'In front of the gate',
        ], $overrides));
    }

    public function test_stop_page_is_public_and_lists_nearby_buildings_nearest_first(): void
    {
        $stop = $this->makeStop();
        $far = Building::create(['building_name' => 'Far Hall']);
        $near = Building::create(['building_name' => 'Near Hall']);
        $stop->stopDistances()->create(['building_id' => $far->id, 'walking_distance_m' => 400, 'walking_time_minutes' => 6]);
        $stop->stopDistances()->create(['building_id' => $near->id, 'walking_distance_m' => 120.5, 'walking_time_minutes' => 2]);

        $this->get("/stops/{$stop->id}")
            ->assertOk()
            ->assertSee('Main Gate')
            ->assertSee('Ikot')
            ->assertSeeInOrder(['Near Hall', '120.5 m', '2 min', 'Far Hall', '400 m'])
            ->assertDontSee('Edit Stop')
            ->assertDontSee('Add walking distance');
    }

    public function test_soft_deleted_buildings_are_hidden_from_stop_page(): void
    {
        $stop = $this->makeStop();
        $building = Building::create(['building_name' => 'Old Annex']);
        $stop->stopDistances()->create(['building_id' => $building->id, 'walking_distance_m' => 50]);
        $building->delete();

        $this->get("/stops/{$stop->id}")->assertOk()->assertDontSee('Old Annex');
    }

    public function test_route_page_lists_stops_in_order_with_links(): void
    {
        $second = $this->makeStop(['stop_name' => 'Library Stop', 'stop_order' => 2]);
        $first = $this->makeStop(['stop_name' => 'Gate Stop', 'stop_order' => 1]);

        $this->get("/routes/{$this->route->id}")
            ->assertOk()
            ->assertSeeInOrder(['Gate Stop', 'Library Stop'])
            ->assertSee(route('stops.show', $first), false)
            ->assertDontSee('+ Add stop');
    }

    public function test_routes_list_links_to_each_routes_stops(): void
    {
        $this->makeStop();
        Route::create(['route_name' => 'Empty']);

        $this->get('/routes')
            ->assertOk()
            ->assertSee(route('routes.show', $this->route).'#stops', false)
            ->assertSee('View 1 stop')
            ->assertSee('No stops yet');
    }

    public function test_route_page_shows_which_buildings_each_stop_leads_to(): void
    {
        $shed = $this->makeStop(['stop_name' => 'North Shed']);
        $lonely = $this->makeStop(['stop_name' => 'Lonely Curb', 'stop_order' => 2]);
        $far = Building::create(['building_name' => 'Far Hall']);
        $near = Building::create(['building_name' => 'Near Hall']);
        $gone = Building::create(['building_name' => 'Gone Hall']);
        $shed->stopDistances()->create(['building_id' => $far->id, 'walking_distance_m' => 300]);
        $shed->stopDistances()->create(['building_id' => $near->id, 'walking_distance_m' => 45.5]);
        $shed->stopDistances()->create(['building_id' => $gone->id, 'walking_distance_m' => 10]);
        $gone->delete();

        $this->get("/routes/{$this->route->id}")
            ->assertOk()
            ->assertSeeInOrder(['North Shed', 'Walk to:', 'Near Hall', '(45.5 m)', 'Far Hall', '(300 m)', 'Lonely Curb', 'no buildings linked yet'])
            ->assertDontSee('Gone Hall')
            ->assertDontSee('add walking distance');

        $this->actingAs(User::factory()->admin()->create())
            ->get("/routes/{$this->route->id}")
            ->assertSee(route('stops.stop-distances.create', $lonely), false);
    }

    public function test_route_edit_page_lists_stops_with_manage_controls(): void
    {
        $stop = $this->makeStop();

        $this->actingAs(User::factory()->admin()->create())
            ->get("/routes/{$this->route->id}/edit")
            ->assertOk()
            ->assertSee('Main Gate')
            ->assertSee(route('routes.stops.create', $this->route), false)
            ->assertSee(route('stops.edit', $stop), false)
            ->assertSee(route('stops.destroy', $stop), false);
    }

    public function test_admin_can_add_a_stop_with_next_order_suggested(): void
    {
        $admin = User::factory()->admin()->create();
        $this->makeStop(['stop_order' => 3]);

        $this->actingAs($admin)
            ->get("/routes/{$this->route->id}/stops/create")
            ->assertOk()
            ->assertSee('value="4"', false);

        $this->actingAs($admin)
            ->post("/routes/{$this->route->id}/stops", [
                'stop_name' => 'Science Complex',
                'stop_order' => 4,
                'latitude' => '14.65',
                'longitude' => '121.07',
            ])
            ->assertRedirect('/stops/'.Stop::firstWhere('stop_name', 'Science Complex')->id)
            ->assertSessionHas('success', 'Stop added. Now add the buildings within walking distance of it.');

        $this->assertDatabaseHas('stops', ['route_id' => $this->route->id, 'stop_name' => 'Science Complex', 'stop_order' => 4]);
    }

    public function test_stop_validation(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->from("/routes/{$this->route->id}/stops/create")
            ->post("/routes/{$this->route->id}/stops", [
                'stop_name' => '',
                'stop_order' => 0,
                'latitude' => '200',
            ])
            ->assertSessionHasErrors(['stop_name', 'stop_order', 'latitude']);
    }

    public function test_admin_can_edit_a_stop(): void
    {
        $stop = $this->makeStop();

        $this->actingAs(User::factory()->admin()->create())
            ->put("/stops/{$stop->id}", ['stop_name' => 'North Gate', 'stop_order' => 2])
            ->assertRedirect("/stops/{$stop->id}");

        $this->assertSame('North Gate', $stop->fresh()->stop_name);
        $this->assertSame(2, (int) $stop->fresh()->stop_order);
    }

    public function test_deleting_a_stop_also_removes_its_walking_distances(): void
    {
        $stop = $this->makeStop();
        $building = Building::create(['building_name' => 'Gym']);
        $distance = $stop->stopDistances()->create(['building_id' => $building->id, 'walking_distance_m' => 80]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete("/stops/{$stop->id}")
            ->assertRedirect("/routes/{$this->route->id}");

        $this->assertModelMissing($stop);
        $this->assertModelMissing($distance);
        $this->assertModelExists($building);
    }

    public function test_route_with_stops_cannot_be_deleted(): void
    {
        $this->makeStop();

        $this->actingAs(User::factory()->admin()->create())
            ->followingRedirects()
            ->delete("/routes/{$this->route->id}")
            ->assertOk()
            ->assertSee('Delete this route&#039;s stops before deleting the route.', false);

        $this->assertModelExists($this->route);
    }

    public function test_normal_users_and_guests_cannot_change_stops(): void
    {
        $stop = $this->makeStop();
        $user = User::factory()->create();

        $this->actingAs($user)->get("/routes/{$this->route->id}/stops/create")->assertForbidden();
        $this->actingAs($user)->post("/routes/{$this->route->id}/stops", ['stop_name' => 'X', 'stop_order' => 9])->assertForbidden();
        $this->actingAs($user)->put("/stops/{$stop->id}", ['stop_name' => 'X', 'stop_order' => 9])->assertForbidden();
        $this->actingAs($user)->delete("/stops/{$stop->id}")->assertForbidden();

        auth()->logout();
        $this->post("/routes/{$this->route->id}/stops", ['stop_name' => 'X', 'stop_order' => 9])->assertRedirect('/login');

        $this->assertSame('Main Gate', $stop->fresh()->stop_name);
        $this->assertDatabaseMissing('stops', ['stop_name' => 'X']);
    }
}
