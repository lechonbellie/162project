<?php

namespace Tests\Feature;

use App\Models\Route;
use App\Models\Stop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteTest extends TestCase
{
    use RefreshDatabase;

    private function makeRoute(array $overrides = []): Route
    {
        return Route::create(array_merge([
            'route_name' => 'Ikot',
            'route_type' => 'Jeepney',
            'description' => 'Campus loop',
        ], $overrides));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/routes')->assertRedirect('/login');
    }

    public function test_index_renders_empty_and_with_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/routes')->assertOk()->assertSee('No routes yet.');

        $this->makeRoute();
        $this->actingAs($user)->get('/routes')->assertOk()->assertSee('Ikot')->assertSee('Jeepney');
    }

    public function test_create_edit_and_show_pages_render(): void
    {
        $user = User::factory()->create();
        $route = $this->makeRoute();
        Stop::create(['route_id' => $route->id, 'stop_name' => 'Second Stop', 'stop_order' => 2]);
        Stop::create(['route_id' => $route->id, 'stop_name' => 'First Stop', 'stop_order' => 1]);

        $this->actingAs($user)->get('/routes/create')->assertOk()->assertSee('Add Route');
        $this->actingAs($user)->get("/routes/{$route->id}/edit")->assertOk()->assertSee('value="Ikot"', false);
        $this->actingAs($user)->get("/routes/{$route->id}")
            ->assertOk()
            ->assertSeeInOrder(['First Stop', 'Second Stop']);
    }

    public function test_route_can_be_created_and_belongs_to_creator(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->followingRedirects()
            ->post('/routes', ['route_name' => 'Toki', 'route_type' => 'Jeepney'])
            ->assertOk()
            ->assertSee('Route created successfully.');

        $this->assertDatabaseHas('routes', ['route_name' => 'Toki', 'user_id' => $user->id]);
    }

    public function test_validation_errors_are_shown(): void
    {
        $this->actingAs(User::factory()->create())
            ->from('/routes/create')
            ->followingRedirects()
            ->post('/routes', ['route_name' => ''])
            ->assertOk()
            ->assertSee('The route name field is required.');
    }

    public function test_route_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $route = $this->makeRoute();

        $this->actingAs($user)
            ->put("/routes/{$route->id}", ['route_name' => 'Ikot (night)'])
            ->assertRedirect('/routes');
        $this->assertSame('Ikot (night)', $route->fresh()->route_name);

        $this->actingAs($user)->delete("/routes/{$route->id}")->assertRedirect('/routes');
        $this->assertModelMissing($route);
    }
}
