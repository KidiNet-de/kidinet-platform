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
                'description' => 'Safe internal chat for siblings and family.',
            ],
            [
                'slug' => 'kidi-browser',
                'name' => 'KidiBrowser',
                'icon' => 'globe-alt',
                'description' => 'Zero-Trust web browsing for kids.',
            ],
            [
                'slug' => 'kidi-youtube',
                'name' => 'KidiYouTube',
                'icon' => 'play-circle',
                'description' => 'Watch safe videos from approved channels.',
            ],
            [
                'slug' => 'kidi-companion',
                'name' => 'KidiCompanion',
                'icon' => 'sparkles',
                'description' => 'Your AI friend for safe chatting and learning.',
            ],
        ];

        foreach ($apps as $app) {
            Application::updateOrCreate(['slug' => $app['slug']], $app);
        }
    }
}
