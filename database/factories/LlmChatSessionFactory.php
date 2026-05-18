<?php

namespace Database\Factories;

use App\Models\ChildProfile;
use App\Models\LlmChatSession;
/**
 * @extends Factory<LlmChatSession>
 */
use Illuminate\Database\Eloquent\Factories\Factory;

class LlmChatSessionFactory extends Factory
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
        ];
    }
}
