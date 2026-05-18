<?php

namespace Database\Factories;

use App\Models\LlmChatMessage;
use App\Models\LlmChatSession;
/**
 * @extends Factory<LlmChatMessage>
 */
use Illuminate\Database\Eloquent\Factories\Factory;

class LlmChatMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'session_id' => LlmChatSession::factory(),
            'sender_type' => $this->faker->randomElement(['child', 'ai', 'system_moderator']),
            'content' => $this->faker->paragraph(),
            'flagged_by_mod' => $this->faker->boolean(5), // 5% chance of being flagged
        ];
    }
}
