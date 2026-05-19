<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apps = [
            [
                'slug' => 'kidi-social',
                'name' => 'KidiSocial',
                'icon' => 'globe-alt',
                'description' => 'Connect with other KidiNet users globally. (External discovery enabled)',
            ],
            [
                'slug' => 'kidi-messenger',
                'name' => 'KidiMessenger',
                'icon' => 'chat-bubble-left-right',
                'description' => 'Internal family-only communication.',
            ],
            [
                'slug' => 'kidi-browser',
                'name' => 'KidiBrowser',
                'icon' => 'globe-alt',
                'description' => 'Zero-Trust web browsing for kids.',
            ],
        ];

        foreach ($apps as $app) {
            Application::updateOrCreate(['slug' => $app['slug']], $app);
        }
    }
}
