<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        MembershipPlan::updateOrCreate(['slug' => 'basic'], [
            'name' => 'Basic',
            'description' => 'Classes, field trips, library, mentoring, the forum, seminars and four shop visits a year.',
            'price_cents' => 5000,
            'shop_visits_per_year' => 4,
            'position' => 1,
        ]);

        MembershipPlan::updateOrCreate(['slug' => 'shop'], [
            'name' => 'Shop',
            'description' => 'Everything in Basic plus unlimited shop access during open shop hours.',
            'price_cents' => 12000,
            'shop_visits_per_year' => null,
            'position' => 2,
        ]);
    }
}
