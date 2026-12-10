<?php

namespace Database\Factories;

use App\Enums\EventCategory;
use App\Models\Event;
use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'summary' => fake()->sentence(),
            'body' => '<p>'.implode('</p><p>', fake()->paragraphs(3)).'</p>',
            'category' => fake()->randomElement(EventCategory::cases()),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+2 months'),
            'location_id' => Location::factory(),
            'capacity' => null,
            'price_cents' => 0,
            'members_only' => false,
            'requires_safety_class' => false,
            'registration_open' => true,
            'published_at' => now()->subDay(),
        ];
    }

    public function withCapacity(int $capacity): static
    {
        return $this->state(fn (): array => ['capacity' => $capacity]);
    }

    public function membersOnly(): static
    {
        return $this->state(fn (): array => ['members_only' => true]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => ['published_at' => null]);
    }
}
