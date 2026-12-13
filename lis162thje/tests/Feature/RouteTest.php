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

    public function test_guests_can_view_routes_but_not_edit(): void
    {
        $route = $this->makeRoute();

        $this->get('/routes')->assertOk()->assertSee('Ikot')->assertDontSee('Add Route');
        $this->get("/routes/{$route->id}")->assertOk()->assertSee('Ikot')->assertDontSee('Edit Route');

        $this->get('/routes/create')->assertRedirect('/login');
        $this->post('/routes', ['route_name' => 'X'])->assertRedirect('/login');
        $this->delete("/routes/{$route->id}")->assertRedirect('/login');
        $this->assertModelExists($route);
    }

    public function test_normal_users_can_view_but_not_edit(): void
    {
        $user = User::factory()->create();
        $route = $this->makeRoute();

        $this->actingAs($user)->get('/routes')->assertOk()->assertDontSee('Add Route');
        $this->actingAs($user)->get("/routes/{$route->id}")->assertOk()->assertDontSee('Edit Route');

        $this->actingAs($user)->get('/routes/create')->assertForbidden();
        $this->actingAs($user)->post('/routes', ['route_name' => 'X'])->assertForbidden();
        $this->actingAs($user)->get("/routes/{$route->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/routes/{$route->id}", ['route_name' => 'X'])->assertForbidden();
        $this->actingAs($user)->delete("/routes/{$route->id}")->assertForbidden();

        $this->assertSame('Ikot', $route->fresh()->route_name);
    }

    public function test_index_renders_empty_and_with_routes(): void
    {
        $user = User::factory()->admin()->create();

        $this->actingAs($user)->get('/routes')->assertOk()->assertSee('No routes yet.');

        $this->makeRoute();
        $this->actingAs($user)->get('/routes')->assertOk()->assertSee('Ikot')->assertSee('Jeepney');
    }

    public function test_create_edit_and_show_pages_render(): void
    {
        $user = User::factory()->admin()->create();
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
        $user = User::factory()->admin()->create();

        $this->actingAs($user)
            ->followingRedirects()
            ->post('/routes', ['route_name' => 'Toki', 'route_type' => 'Jeepney'])
            ->assertOk()
            ->assertSee('Route created successfully.');

        $this->assertDatabaseHas('routes', ['route_name' => 'Toki', 'user_id' => $user->id]);
    }

    public function test_validation_errors_are_shown(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->from('/routes/create')
            ->followingRedirects()
            ->post('/routes', ['route_name' => ''])
            ->assertOk()
            ->assertSee('The route name field is required.');
    }

    public function test_route_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->admin()->create();
        $route = $this->makeRoute();

        $this->actingAs($user)
            ->put("/routes/{$route->id}", ['route_name' => 'Ikot (night)'])
            ->assertRedirect('/routes');
        $this->assertSame('Ikot (night)', $route->fresh()->route_name);

        $this->actingAs($user)->delete("/routes/{$route->id}")->assertRedirect('/routes');
        $this->assertModelMissing($route);
    }
}
