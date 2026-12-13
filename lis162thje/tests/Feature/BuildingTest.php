<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildingTest extends TestCase
{
    use RefreshDatabase;

    private function makeBuilding(array $overrides = []): Building
    {
        return Building::create(array_merge([
            'building_name' => 'Main Library',
            'building_type' => 'Library',
            'latitude' => 14.6537,
            'longitude' => 121.0685,
            'description' => 'Central library',
        ], $overrides));
    }

    public function test_guests_can_view_the_list_but_not_edit(): void
    {
        $building = $this->makeBuilding();

        $this->get('/buildings')
            ->assertOk()
            ->assertSee('Main Library')
            ->assertSee('Log in')
            ->assertDontSee('Add Building')
            ->assertDontSee(route('buildings.edit', $building), false);

        $this->get('/buildings/create')->assertRedirect('/login');
        $this->post('/buildings', ['building_name' => 'X'])->assertRedirect('/login');
        $this->delete("/buildings/{$building->id}")->assertRedirect('/login');
        $this->assertNotSoftDeleted($building);
    }

    public function test_normal_users_can_view_but_not_edit(): void
    {
        $user = User::factory()->create();
        $building = $this->makeBuilding();

        $this->actingAs($user)->get('/buildings')
            ->assertOk()
            ->assertSee('Main Library')
            ->assertDontSee('Add Building')
            ->assertDontSee(route('buildings.edit', $building), false);

        $this->actingAs($user)->get('/buildings/create')->assertForbidden();
        $this->actingAs($user)->post('/buildings', ['building_name' => 'X'])->assertForbidden();
        $this->actingAs($user)->get("/buildings/{$building->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/buildings/{$building->id}", ['building_name' => 'X'])->assertForbidden();
        $this->actingAs($user)->delete("/buildings/{$building->id}")->assertForbidden();

        $this->assertDatabaseMissing('buildings', ['building_name' => 'X']);
        $this->assertNotSoftDeleted($building);
    }

    public function test_admins_see_edit_controls(): void
    {
        $building = $this->makeBuilding();

        $this->actingAs(User::factory()->admin()->create())->get('/buildings')
            ->assertOk()
            ->assertSee('Add Building')
            ->assertSee(route('buildings.edit', $building), false)
            ->assertSee('Admin');
    }

    public function test_index_uses_app_layout_and_lists_buildings(): void
    {
        $this->makeBuilding();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/buildings')
            ->assertOk()
            ->assertSee('Main Library')
            ->assertSee('121.0685')
            ->assertSee(route('routes.index'), false); // nav bar is present
    }

    public function test_create_and_edit_pages_render(): void
    {
        $user = User::factory()->admin()->create();
        $building = $this->makeBuilding();

        $this->actingAs($user)->get('/buildings/create')->assertOk()->assertSee('Add Building');
        $this->actingAs($user)->get("/buildings/{$building->id}/edit")->assertOk()->assertSee('Main Library');
    }

    public function test_building_can_be_created_with_coordinates(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/buildings', [
                'building_name' => 'Science Hall',
                'latitude' => '14.65',
                'longitude' => '121.07',
            ])
            ->assertRedirect('/buildings')
            ->assertSessionHas('success');

        $building = Building::firstWhere('building_name', 'Science Hall');
        $this->assertEquals(14.65, (float) $building->latitude);
        $this->assertEquals(121.07, (float) $building->longitude);
    }

    public function test_success_message_is_displayed_after_redirect(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->followingRedirects()
            ->post('/buildings', ['building_name' => 'Gym'])
            ->assertOk()
            ->assertSee('Building added successfully!');
    }

    public function test_validation_errors_are_shown_and_input_is_kept(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->from('/buildings/create')
            ->followingRedirects()
            ->post('/buildings', ['building_name' => '', 'building_type' => 'Dormitory'])
            ->assertOk()
            ->assertSee('The building name field is required.')
            ->assertSee('value="Dormitory"', false);
    }

    public function test_building_can_be_updated_without_a_type(): void
    {
        $building = $this->makeBuilding();

        $this->actingAs(User::factory()->admin()->create())
            ->put("/buildings/{$building->id}", ['building_name' => 'Renamed', 'building_type' => ''])
            ->assertRedirect('/buildings')
            ->assertSessionHasNoErrors();

        $this->assertSame('Renamed', $building->fresh()->building_name);
        $this->assertNull($building->fresh()->building_type);
    }

    public function test_building_can_be_deleted(): void
    {
        $building = $this->makeBuilding();

        $this->actingAs(User::factory()->admin()->create())
            ->delete("/buildings/{$building->id}")
            ->assertRedirect('/buildings')
            ->assertSessionHas('success');

        $this->assertSoftDeleted($building);
    }
}
