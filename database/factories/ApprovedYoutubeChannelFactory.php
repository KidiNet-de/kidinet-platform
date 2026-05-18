<?php

namespace Database\Factories;

use App\Models\ApprovedYoutubeChannel;
use App\Models\ChildProfile;
/**
 * @extends Factory<ApprovedYoutubeChannel>
 */
use Illuminate\Database\Eloquent\Factories\Factory;

class ApprovedYoutubeChannelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_profile_id' => ChildProfile::factory(),
            'channel_id' => 'UC'.$this->faker->regexify('[a-zA-Z0-9_-]{22}'),
            'channel_name' => $this->faker->words(3, true),
        ];
    }
}
