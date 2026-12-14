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
            ->assertSee(route('stops.edit', $lonely).'#walkable-buildings', false);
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
        foreach ([1, 2, 3] as $order) {
            $this->makeStop(['stop_name' => "Stop {$order}", 'stop_order' => $order]);
        }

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
            ->assertSessionHas('success', 'Stop added successfully.');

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
        $this->makeStop(['stop_name' => 'Second', 'stop_order' => 2]);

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

    public function test_admin_can_add_walkable_buildings_while_adding_a_stop(): void
    {
        $admin = User::factory()->admin()->create();
        $library = Building::create(['building_name' => 'Main Library']);
        $palma = Building::create(['building_name' => 'Palma Hall']);

        $this->actingAs($admin)
            ->get("/routes/{$this->route->id}/stops/create")
            ->assertOk()
            ->assertSee('Walkable buildings')
            ->assertSee('Palma Hall');

        $this->actingAs($admin)
            ->post("/routes/{$this->route->id}/stops", [
                'stop_name' => 'AS Steps',
                'stop_order' => 1,
                'distances' => [
                    ['building_id' => $library->id, 'walking_distance_m' => '120', 'walking_time_minutes' => '2'],
                    ['building_id' => $palma->id, 'walking_distance_m' => '40', 'walking_time_minutes' => ''],
                    // An unused blank row is ignored.
                    ['building_id' => '', 'walking_distance_m' => '', 'walking_time_minutes' => ''],
                ],
            ])
            ->assertSessionHasNoErrors();

        $stop = Stop::firstWhere('stop_name', 'AS Steps');
        $this->assertSame(2, $stop->stopDistances()->count());
        $this->assertDatabaseHas('stop_distances', ['stop_id' => $stop->id, 'building_id' => $palma->id, 'walking_time_minutes' => null]);
    }

    public function test_editing_a_stop_updates_adds_and_removes_walkable_buildings(): void
    {
        $admin = User::factory()->admin()->create();
        $stop = $this->makeStop();
        $library = Building::create(['building_name' => 'Main Library']);
        $palma = Building::create(['building_name' => 'Palma Hall']);
        $melchor = Building::create(['building_name' => 'Melchor Hall']);
        $stop->stopDistances()->create(['building_id' => $library->id, 'walking_distance_m' => 100]);
        $stop->stopDistances()->create(['building_id' => $palma->id, 'walking_distance_m' => 200]);

        // The edit form shows the stop's current walkable buildings, even when some are linked.
        $this->actingAs($admin)
            ->get("/stops/{$stop->id}/edit")
            ->assertOk()
            ->assertSee('Walkable buildings')
            ->assertSee('value="100"', false)
            ->assertSee('value="200"', false);

        $this->actingAs($admin)
            ->put("/stops/{$stop->id}", [
                'stop_name' => 'Main Gate',
                'stop_order' => 1,
                'distances' => [
                    ['building_id' => $library->id, 'walking_distance_m' => '150', 'walking_time_minutes' => '3'],
                    ['building_id' => $melchor->id, 'walking_distance_m' => '300'],
                ],
            ])
            ->assertRedirect("/stops/{$stop->id}")
            ->assertSessionHasNoErrors();

        $this->assertEqualsCanonicalizing([$library->id, $melchor->id], $stop->stopDistances()->pluck('building_id')->all());
        $this->assertEquals(150, (float) $stop->stopDistances()->firstWhere('building_id', $library->id)->walking_distance_m);
    }

    public function test_removing_every_row_unlinks_all_buildings_but_keeps_soft_deleted_ones(): void
    {
        $stop = $this->makeStop();
        $library = Building::create(['building_name' => 'Main Library']);
        $old = Building::create(['building_name' => 'Old Building']);
        $stop->stopDistances()->create(['building_id' => $library->id, 'walking_distance_m' => 100]);
        $stop->stopDistances()->create(['building_id' => $old->id, 'walking_distance_m' => 100]);
        $old->delete();

        $this->actingAs(User::factory()->admin()->create())
            ->put("/stops/{$stop->id}", ['stop_name' => 'Main Gate', 'stop_order' => 1])
            ->assertSessionHasNoErrors();

        $this->assertSame([$old->id], $stop->stopDistances()->pluck('building_id')->all());
    }

    public function test_walkable_building_rows_are_validated(): void
    {
        $stop = $this->makeStop();
        $library = Building::create(['building_name' => 'Main Library']);

        $this->actingAs(User::factory()->admin()->create())
            ->from("/stops/{$stop->id}/edit")
            ->put("/stops/{$stop->id}", [
                'stop_name' => 'Renamed',
                'stop_order' => 1,
                'distances' => [
                    ['building_id' => $library->id, 'walking_distance_m' => '100'],
                    ['building_id' => $library->id, 'walking_distance_m' => '-1'],
                    ['building_id' => '', 'walking_distance_m' => '50'],
                ],
            ])
            ->assertRedirect("/stops/{$stop->id}/edit")
            ->assertSessionHasErrors([
                'distances.1.building_id' => 'This building is listed more than once.',
                'distances.1.walking_distance_m',
                'distances.2.building_id' => 'Choose a building.',
            ]);

        // Nothing is saved when a row is invalid.
        $this->assertSame('Main Gate', $stop->fresh()->stop_name);
        $this->assertSame(0, StopDistance::count());
    }

    /** Stop names on the route, in stop_order, keyed by their order number. */
    private function orderedNames(): array
    {
        return $this->route->stops()->get()->pluck('stop_name', 'stop_order')->all();
    }

    private function makeStops(array $names): array
    {
        return collect($names)->values()
            ->map(fn ($name, $i) => $this->makeStop(['stop_name' => $name, 'stop_order' => $i + 1]))
            ->all();
    }

    public function test_adding_a_stop_in_the_middle_shifts_the_later_stops(): void
    {
        $this->makeStops(['A', 'B', 'C']);

        $this->actingAs(User::factory()->admin()->create())
            ->post("/routes/{$this->route->id}/stops", ['stop_name' => 'New', 'stop_order' => 2])
            ->assertSessionHasNoErrors();

        $this->assertSame([1 => 'A', 2 => 'New', 3 => 'B', 4 => 'C'], $this->orderedNames());
    }

    public function test_a_number_past_the_end_puts_the_stop_last(): void
    {
        $this->makeStops(['A', 'B']);

        $this->actingAs(User::factory()->admin()->create())
            ->post("/routes/{$this->route->id}/stops", ['stop_name' => 'New', 'stop_order' => 9])
            ->assertSessionHasNoErrors();

        $this->assertSame([1 => 'A', 2 => 'B', 3 => 'New'], $this->orderedNames());
    }

    public function test_moving_a_stop_renumbers_the_others(): void
    {
        [$a, $b, $c, $d] = $this->makeStops(['A', 'B', 'C', 'D']);
        $admin = User::factory()->admin()->create();

        // Move D up to 2nd.
        $this->actingAs($admin)
            ->put("/stops/{$d->id}", ['stop_name' => 'D', 'stop_order' => 2])
            ->assertSessionHasNoErrors();
        $this->assertSame([1 => 'A', 2 => 'D', 3 => 'B', 4 => 'C'], $this->orderedNames());

        // Move A down to 3rd.
        $this->actingAs($admin)
            ->put("/stops/{$a->id}", ['stop_name' => 'A', 'stop_order' => 3])
            ->assertSessionHasNoErrors();
        $this->assertSame([1 => 'D', 2 => 'B', 3 => 'A', 4 => 'C'], $this->orderedNames());

        // Saving without changing the number leaves the order alone.
        $this->actingAs($admin)
            ->put("/stops/{$b->id}", ['stop_name' => 'B renamed', 'stop_order' => 2])
            ->assertSessionHasNoErrors();
        $this->assertSame([1 => 'D', 2 => 'B renamed', 3 => 'A', 4 => 'C'], $this->orderedNames());
    }

    public function test_deleting_a_stop_closes_the_gap(): void
    {
        [, $b] = $this->makeStops(['A', 'B', 'C']);

        $this->actingAs(User::factory()->admin()->create())
            ->delete("/stops/{$b->id}")
            ->assertSessionHasNoErrors();

        $this->assertSame([1 => 'A', 2 => 'C'], $this->orderedNames());
    }

    public function test_other_routes_are_not_renumbered(): void
    {
        $this->makeStops(['A', 'B']);
        $other = Route::create(['route_name' => 'Toki']);
        $otherStop = $other->stops()->create(['stop_name' => 'Elsewhere', 'stop_order' => 1]);

        $this->actingAs(User::factory()->admin()->create())
            ->post("/routes/{$this->route->id}/stops", ['stop_name' => 'New', 'stop_order' => 1])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, (int) $otherStop->fresh()->stop_order);
    }
}
