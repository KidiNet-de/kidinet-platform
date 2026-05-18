<?php

namespace Database\Factories;

use App\Models\DomainWhitelist;
use App\Models\Family;
/**
 * @extends Factory<DomainWhitelist>
 */
use Illuminate\Database\Eloquent\Factories\Factory;

class DomainWhitelistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'family_id' => $this->faker->boolean(80) ? Family::factory() : null, // 80% chance of being family-specific
            'domain' => $this->faker->domainName(),
        ];
    }
}
