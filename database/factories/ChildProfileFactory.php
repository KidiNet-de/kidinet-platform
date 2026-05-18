<?php

namespace Database\Factories;

use App\Models\ChildProfile;
use App\Models\Family;
/**
 * @extends Factory<ChildProfile>
 */
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'family_id' => Family::factory(),
            'pseudonym' => $this->faker->firstName(),
            'birth_year' => $this->faker->numberBetween(now()->year - 12, now()->year - 3),
            'content_level' => $this->faker->randomElement(['strict', 'moderate', 'custom']),
        ];
    }
}
