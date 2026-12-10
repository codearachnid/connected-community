<?php

namespace Tests\Feature;

use App\Models\Credential;
use App\Models\Event;
use App\Models\Membership;
use App\Models\User;
use App\States\Registration\Attended;
use App\States\Registration\Cancelled;
use App\States\Registration\Confirmed;
use App\States\Registration\Waitlisted;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_takes_a_seat_until_the_event_is_full_then_waitlists(): void
    {
        $event = Event::factory()->withCapacity(1)->create();

        $first = $event->register(User::factory()->create());
        $second = $event->register(User::factory()->create());

        $this->assertTrue($first->state->equals(Confirmed::class));
        $this->assertTrue($second->state->equals(Waitlisted::class));
        $this->assertSame(0, $event->seatsRemaining());
    }

    public function test_registering_twice_returns_the_existing_registration(): void
    {
        $event = Event::factory()->create();
        $user = User::factory()->create();

        $this->assertTrue($event->register($user)->is($event->register($user)));
        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_cancelling_a_confirmed_seat_promotes_the_oldest_waitlisted_registration(): void
    {
        $event = Event::factory()->withCapacity(1)->create();
        $confirmed = $event->register(User::factory()->create());
        $this->travel(1)->minute();
        $firstInLine = $event->register(User::factory()->create());
        $this->travel(1)->minute();
        $secondInLine = $event->register(User::factory()->create());

        $confirmed->cancel();

        $this->assertTrue($confirmed->fresh()->state->equals(Cancelled::class));
        $this->assertTrue($firstInLine->fresh()->state->equals(Confirmed::class));
        $this->assertTrue($secondInLine->fresh()->state->equals(Waitlisted::class));
    }

    public function test_cancelling_a_waitlist_spot_promotes_nobody(): void
    {
        $event = Event::factory()->withCapacity(1)->create();
        $event->register(User::factory()->create());
        $waitlisted = $event->register(User::factory()->create());

        $waitlisted->cancel();

        $this->assertSame(1, $event->seatsTaken());
        $this->assertSame(0, $event->registrations()->whereState('state', Waitlisted::class)->count());
    }

    public function test_rejoining_after_cancelling_goes_to_the_back_of_the_waitlist(): void
    {
        $event = Event::factory()->withCapacity(1)->create();
        $seatHolder = $event->register(User::factory()->create());
        $rejoiner = User::factory()->create();
        $event->register($rejoiner)->cancel();
        $this->travel(1)->minute();
        $patient = $event->register(User::factory()->create());
        $this->travel(1)->minute();

        $event->register($rejoiner);
        $seatHolder->cancel();

        $this->assertTrue($patient->fresh()->state->equals(Confirmed::class));
    }

    public function test_attended_registrations_still_hold_their_seat(): void
    {
        $event = Event::factory()->withCapacity(1)->create();
        $event->register(User::factory()->create())->state->transitionTo(Attended::class);

        $this->assertFalse($event->hasSeatAvailable());
    }

    public function test_members_only_events_require_an_active_membership(): void
    {
        $event = Event::factory()->membersOnly()->create();
        $lapsed = User::factory()->create();
        Membership::factory()->for($lapsed)->expired()->create();
        $member = User::factory()->create();
        Membership::factory()->for($member)->create();

        $this->assertNotNull($event->ineligibilityReason($lapsed));
        $this->assertNull($event->ineligibilityReason($member));

        $this->expectException(DomainException::class);
        $event->register($lapsed);
    }

    public function test_safety_class_events_require_a_current_safety_credential(): void
    {
        $event = Event::factory()->create(['requires_safety_class' => true]);
        $user = User::factory()->create();

        $this->assertNotNull($event->ineligibilityReason($user));

        Credential::factory()->for($user)->create(['expires_at' => today()->subDay()]);
        $this->assertNotNull($event->ineligibilityReason($user), 'An expired credential does not count.');

        Credential::factory()->for($user)->create();
        $this->assertNull($event->ineligibilityReason($user));
    }

    public function test_closed_and_past_events_refuse_registration(): void
    {
        $user = User::factory()->create();

        $this->assertNotNull(Event::factory()->create(['registration_open' => false])->ineligibilityReason($user));
        $this->assertNotNull(Event::factory()->create(['starts_at' => now()->subHour()])->ineligibilityReason($user));
    }

    public function test_membership_status_is_derived_from_dates(): void
    {
        $active = Membership::factory()->create();
        $recentlyLapsed = Membership::factory()->expired(monthsAgo: 3)->create();
        $longLapsed = Membership::factory()->expired(monthsAgo: 13)->create();

        $this->assertTrue($active->isActive());
        $this->assertFalse($recentlyLapsed->isActive());
        $this->assertTrue($recentlyLapsed->isWithinRejoinGrace());
        $this->assertFalse($longLapsed->isWithinRejoinGrace());
    }
}
