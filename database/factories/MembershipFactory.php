<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Membership>
 */
class MembershipFactory extends Factory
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
            'membership_plan_id' => MembershipPlan::factory(),
            'starts_at' => today()->subMonth(),
            'expires_at' => today()->addMonths(11),
            'amount_cents' => 5000,
            'payment_method' => PaymentMethod::Cash,
        ];
    }

    public function expired(int $monthsAgo = 1): static
    {
        return $this->state(fn (): array => [
            'starts_at' => today()->subMonths($monthsAgo + 12),
            'expires_at' => today()->subMonths($monthsAgo),
        ]);
    }
}
