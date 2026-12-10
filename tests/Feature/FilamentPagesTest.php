<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Renders every resource page in every panel so a broken form or table
 * schema fails here rather than in front of the board.
 */
class FilamentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_resource_list_create_and_edit_page_renders_for_an_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::factory()->create()->assignRole(Role::Admin);
        $event = Event::factory()->withCapacity(5)->create();
        $event->register(User::factory()->create());

        foreach (Filament::getPanels() as $panel) {
            Filament::setCurrentPanel($panel);

            foreach ($panel->getResources() as $resource) {
                $this->actingAs($admin)->get($resource::getUrl('index', panel: $panel->getId()))->assertOk();

                if ($resource::hasPage('create')) {
                    $this->actingAs($admin)->get($resource::getUrl('create', panel: $panel->getId()))->assertOk();
                }

                if ($resource::hasPage('edit') && $record = $resource::getModel()::query()->first()) {
                    $this->actingAs($admin)->get($resource::getUrl('edit', ['record' => $record], panel: $panel->getId()))->assertOk();
                }
            }
        }
    }

    public function test_the_member_profile_page_renders(): void
    {
        $this->actingAs(User::factory()->create())->get('/member/profile')->assertOk()->assertSee('Show me in the member directory');
    }

    public function test_members_only_see_their_own_registrations(): void
    {
        $event = Event::factory()->create(['title' => 'Mine']);
        $other = Event::factory()->create(['title' => 'Theirs']);
        $me = User::factory()->create();
        $event->register($me);
        $other->register(User::factory()->create());

        $this->actingAs($me)->get('/member/registrations')
            ->assertOk()
            ->assertSee('Mine')
            ->assertDontSee('Theirs');
    }
}
