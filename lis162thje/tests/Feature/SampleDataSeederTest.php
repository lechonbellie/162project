<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Route;
use App\Models\Stop;
use App\Models\StopDistance;
use App\Models\User;
use Database\Seeders\SampleDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SampleDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_linked_sample_data_and_can_run_twice(): void
    {
        $this->seed(SampleDataSeeder::class);
        $this->seed(SampleDataSeeder::class);

        $this->assertSame(71, Building::count());
        $this->assertSame(['Ikot', 'Katipunan', 'SM North / MRT / Philcoa', 'Toki'], Route::orderBy('route_name')->pluck('route_name')->all());
        $this->assertSame(133, Stop::count());
        $this->assertSame(166, StopDistance::count());

        $ikot = Route::firstWhere('route_name', 'Ikot');
        $this->assertSame(range(1, 30), $ikot->stops->pluck('stop_order')->map(fn ($o) => (int) $o)->all());
        $this->assertSame(['CHK', 'SOLAIR', 'ISSI'], $ikot->stops->take(3)->pluck('stop_name')->all());
        $this->assertSame('CSWCD', $ikot->stops->last()->stop_name);

        // A route can pass the same stop twice: Toki goes by Freshie Walk going and coming back.
        $this->assertSame(2, Route::firstWhere('route_name', 'Toki')->stops()->where('stop_name', 'Freshie Walk')->count());

        $this->get('/buildings/'.Building::firstWhere('building_name', 'Tandang Sora Hall')->id)
            ->assertOk()
            ->assertSeeInOrder(['CSWCD', '50 m', '1 min']);

        // A stop named after a building is still a stop; the building is linked by a walking distance.
        $vinzonsStop = Stop::firstWhere('stop_name', 'Vinzons Hall');
        $this->assertSame('Vinzons Hall', $vinzonsStop->stopDistances->first()->building->building_name);
    }

    public function test_buildings_come_with_their_campus_map_grid(): void
    {
        $this->seed(SampleDataSeeder::class);

        $this->assertSame(
            'University Library, School of Library and Information Studies, Bulwagan ng Dangal. Campus map grid: B4, B5.',
            Building::firstWhere('building_name', 'Gonzalez Hall')->description
        );
        $this->assertSame(0, Building::whereNull('building_type')->count());
        $this->assertSame(0, Building::where('description', 'not like', '%Campus map grid: %')->count());
    }

    public function test_it_keeps_existing_buildings_as_they_are(): void
    {
        $palma = Building::create(['building_name' => 'Palma Hall', 'building_type' => 'My Type', 'latitude' => 14.6533]);

        $this->seed(SampleDataSeeder::class);

        $this->assertSame(1, Building::where('building_name', 'Palma Hall')->count());
        $this->assertSame('My Type', $palma->fresh()->building_type);
        $this->assertTrue(Stop::firstWhere('stop_name', 'AS')->stopDistances()->where('building_id', $palma->id)->exists());
    }

    public function test_database_seeder_includes_sample_data(): void
    {
        $this->seed();

        $this->assertSame(2, User::count());
        $this->assertSame(4, Route::count());
    }
}
