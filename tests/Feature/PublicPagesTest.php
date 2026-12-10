<?php

namespace Tests\Feature;

use App\Livewire\EventRegistration;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\User;
use App\States\Registration\Confirmed;
use App\States\Registration\Waitlisted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_upcoming_published_events_and_public_news(): void
    {
        Event::factory()->create(['title' => 'Published Class']);
        Event::factory()->draft()->create(['title' => 'Draft Class']);
        Event::factory()->create(['title' => 'Last Month', 'starts_at' => now()->subMonth()]);
        Announcement::factory()->create(['title' => 'Public News']);
        Announcement::factory()->create(['title' => 'Private News', 'is_public' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Published Class')
            ->assertDontSee('Draft Class')
            ->assertDontSee('Last Month')
            ->assertSee('Public News')
            ->assertDontSee('Private News');
    }

    public function test_events_index_filters_by_category(): void
    {
        Event::factory()->create(['title' => 'A Meeting', 'category' => 'meeting']);
        Event::factory()->create(['title' => 'A Class', 'category' => 'class']);

        $this->get('/events?category=class')->assertOk()->assertSee('A Class')->assertDontSee('A Meeting');
    }

    public function test_draft_events_and_private_news_are_not_found(): void
    {
        $this->get(route('events.show', Event::factory()->draft()->create()))->assertNotFound();
        $this->get(route('news.show', Announcement::factory()->create(['is_public' => false])))->assertNotFound();
    }

    public function test_event_page_shows_details_and_the_registration_box(): void
    {
        $event = Event::factory()->withCapacity(10)->create(['price_cents' => 4000]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee('$40.00')
            ->assertSee('Sign in to register')
            ->assertSeeLivewire(EventRegistration::class);
    }

    public function test_members_register_and_cancel_through_the_livewire_box(): void
    {
        $event = Event::factory()->withCapacity(1)->create();
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(EventRegistration::class, ['event' => $event])
            ->call('register')
            ->assertSee("You're registered.")
            ->call('cancel')
            ->assertSee('Register');

        $this->assertSame(0, $event->seatsTaken());
    }

    public function test_full_events_offer_the_waitlist(): void
    {
        $event = Event::factory()->withCapacity(1)->create();
        $event->register(User::factory()->create());
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(EventRegistration::class, ['event' => $event])
            ->assertSee('Join the waitlist')
            ->call('register')
            ->assertSee("You're on the waitlist.");

        $this->assertTrue($event->registrations()->whereBelongsTo($user)->first()->state->equals(Waitlisted::class));
    }

    public function test_ineligible_members_see_why(): void
    {
        $event = Event::factory()->membersOnly()->create();

        Livewire::actingAs(User::factory()->create())
            ->test(EventRegistration::class, ['event' => $event])
            ->assertSee('This event is for members.')
            ->assertDontSee('wire:click="register"', escape: false);

        $this->assertSame(0, $event->registrations()->whereState('state', Confirmed::class)->count());
    }
}
