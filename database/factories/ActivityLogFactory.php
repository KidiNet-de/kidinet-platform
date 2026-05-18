<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\ChildProfile;
/**
 * @extends Factory<ActivityLog>
 */
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['web_visit', 'youtube_watch', 'game_launch']);
        $metadata = match ($type) {
            'web_visit' => ['url' => $this->faker->url(), 'title' => $this->faker->sentence()],
            'youtube_watch' => ['video_id' => $this->faker->regexify('[a-zA-Z0-9_-]{11}'), 'duration' => $this->faker->numberBetween(60, 3600)],
            'game_launch' => ['game_id' => $this->faker->word(), 'session_id' => $this->faker->uuid()],
        };

        return [
            'child_profile_id' => ChildProfile::factory(),
            'activity_type' => $type,
            'metadata' => $metadata,
        ];
    }
}
