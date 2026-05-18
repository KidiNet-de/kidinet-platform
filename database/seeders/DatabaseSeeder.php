<?php

namespace Database\Seeders;

use App\Models\ChildProfile;
use App\Models\Family;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ApplicationSeeder::class);

        $family = Family::factory()->create([
            'name' => 'Demo Family',
        ]);

        User::factory()->create([
            'family_id' => $family->id,
            'name' => 'Test Parent',
            'email' => 'parent@example.com',
        ]);

        ChildProfile::factory()->count(2)->create([
            'family_id' => $family->id,
        ]);
    }
}
