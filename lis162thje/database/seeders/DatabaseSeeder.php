<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Demo accounts. Both use the factory's default password ('password').
        // Safe to run more than once: existing accounts are left as they are.

        // Admin: can add, edit and delete everything.
        $this->createUserIfMissing('test@example.com', 'Test User', admin: true);

        // Student viewer: can browse buildings, routes and stops but not change them.
        $this->createUserIfMissing('student@example.com', 'Student Viewer', admin: false);

        // Sample buildings, routes, stops and walking distances.
        $this->call(SampleDataSeeder::class);
    }

    private function createUserIfMissing(string $email, string $name, bool $admin): void
    {
        if (User::where('email', $email)->exists()) {
            return;
        }

        $factory = $admin ? User::factory()->admin() : User::factory();

        $factory->create([
            'name' => $name,
            'email' => $email,
        ]);
    }
}
