<?php

namespace Database\Factories;

use App\Models\ShopVisit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShopVisit>
 */
class ShopVisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'visited_at' => fake()->dateTimeBetween('-6 months'),
        ];
    }
}
