<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role as RoleModel;

class DatabaseSeeder extends Seeder
{
    /**
     * Baseline data that is safe to run in production (idempotent), plus
     * demo content locally. Set ADMIN_EMAIL and ADMIN_PASSWORD before the
     * first production seed to create the platform admin.
     */
    public function run(): void
    {
        foreach (Role::cases() as $role) {
            RoleModel::findOrCreate($role->value);
        }

        $this->call(MembershipPlanSeeder::class);

        $adminEmail = env('ADMIN_EMAIL', app()->isLocal() ? 'admin@example.com' : null);

        if ($adminEmail) {
            User::firstOrCreate(['email' => $adminEmail], [
                'name' => 'Platform Admin',
                'password' => env('ADMIN_PASSWORD', 'password'),
                'email_verified_at' => now(),
            ])->assignRole(Role::Admin);
        }

        if (app()->isLocal()) {
            $this->call(DemoSeeder::class);
        }
    }
}
