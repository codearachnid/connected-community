<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PanelAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    /**
     * @return array<string, array{0: ?Role, 1: list<string>}>
     */
    public static function rolesAndPanels(): array
    {
        return [
            'member' => [null, ['member']],
            'community manager' => [Role::CommunityManager, ['member', 'community']],
            'treasurer' => [Role::Treasurer, ['member', 'finance']],
            'admin' => [Role::Admin, ['member', 'community', 'finance', 'admin']],
        ];
    }

    /**
     * @param  list<string>  $allowed
     */
    #[DataProvider('rolesAndPanels')]
    public function test_each_role_reaches_only_its_panels(?Role $role, array $allowed): void
    {
        $user = User::factory()->create();

        if ($role) {
            $user->assignRole($role);
        }

        foreach (['member', 'community', 'finance', 'admin'] as $panel) {
            $this->actingAs($user)
                ->get("/{$panel}")
                ->assertStatus(in_array($panel, $allowed, true) ? 200 : 403);
        }
    }

    public function test_guests_are_sent_to_the_panel_login(): void
    {
        $this->get('/member')->assertRedirect('/member/login');
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_unverified_members_must_verify_their_email(): void
    {
        $this->actingAs(User::factory()->unverified()->create())
            ->get('/member')
            ->assertRedirect();
    }
}
