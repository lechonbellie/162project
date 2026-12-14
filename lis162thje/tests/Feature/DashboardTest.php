<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Route;
use App\Models\User;
use Database\Seeders\SampleDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_public_home_with_search_stats_and_routes(): void
    {
        $this->seed(SampleDataSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Where do you need to go?')
            ->assertSee('<option value="Gonzalez Hall">', false)
            ->assertSeeInOrder(['Buildings', '71', 'Routes', '4', 'Stops', '133'])
            ->assertSee('CHK &rarr; CSWCD', false)
            ->assertSee('create an account')
            ->assertDontSee('Needs attention');

        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_logged_in_users_are_sent_from_home_to_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertRedirect('/dashboard');
    }

    public function test_students_get_search_stats_and_routes_but_no_admin_panels(): void
    {
        $this->seed(SampleDataSeeder::class);

        $this->actingAs(User::factory()->create(['name' => 'Juan']))
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Hi, Juan.')
            ->assertSee('Where do you need to go?')
            ->assertSee('Ikot')
            ->assertSee('Toki')
            ->assertDontSee("You're logged in!")
            ->assertDontSee('Needs attention')
            ->assertDontSee(route('buildings.create'), false);
    }

    public function test_admins_see_quick_actions_and_data_gaps(): void
    {
        $this->seed(SampleDataSeeder::class);
        Building::create(['building_name' => 'Lonely Annex']);
        Route::create(['route_name' => 'Empty Route']);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee(route('buildings.create'), false)
            ->assertSee(route('routes.create'), false)
            ->assertSee('Needs attention')
            // 13 sample buildings no stop serves yet, plus the one added here.
            ->assertSeeInOrder(['Buildings no stop reaches', '(14)'])
            ->assertSeeInOrder(['Routes with no stops', '(1)', 'Empty Route'])
            // Landmark stops such as Checkpoint have no building beside them.
            ->assertSeeInOrder(['Stops with no nearby buildings', 'Checkpoint'])
            ->assertSee('Missing coordinates');
    }

    public function test_admin_panel_says_all_clear_when_nothing_is_missing(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Everything is linked up. Nothing needs attention.');
    }

    public function test_search_with_one_match_jumps_to_the_building(): void
    {
        $this->seed(SampleDataSeeder::class);
        $library = Building::firstWhere('building_name', 'Gonzalez Hall');

        $this->get('/buildings?q=gonzalez')->assertRedirect(route('buildings.show', $library));
    }

    public function test_search_with_several_or_no_matches_shows_filtered_list(): void
    {
        $this->seed(SampleDataSeeder::class);

        $this->get('/buildings?q=hall')
            ->assertOk()
            ->assertSee('results for “hall”', false)
            ->assertSee('>Quezon Hall</a>', false)
            ->assertDontSee('>Shopping Center</a>', false); // still offered as a search suggestion, but not a result

        $this->get('/buildings?q=academic')
            ->assertOk()
            ->assertSee('>Palma Hall</a>', false)
            ->assertSee('>Melchor Hall</a>', false)
            ->assertDontSee('>Quezon Hall</a>', false);

        $this->get('/buildings?q=zzz')
            ->assertOk()
            ->assertSee('No buildings match your search.');
    }
}
