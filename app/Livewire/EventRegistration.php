<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Registration;
use DomainException;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Register / cancel / waitlist box on the public event page.
 */
class EventRegistration extends Component
{
    public Event $event;

    public function register(): void
    {
        $user = auth()->user();

        if ($user === null) {
            $this->redirectRoute('filament.member.auth.login');

            return;
        }

        try {
            $this->event->register($user);
        } catch (DomainException $exception) {
            $this->addError('registration', $exception->getMessage());
        }

        unset($this->registration);
    }

    public function cancel(): void
    {
        $this->registration?->cancel();

        unset($this->registration);
    }

    #[Computed]
    public function registration(): ?Registration
    {
        $user = auth()->user();

        return $user ? $this->event->registrations()->whereBelongsTo($user)->first() : null;
    }

    public function render(): View
    {
        $user = auth()->user();

        return view('livewire.event-registration', [
            'seatsRemaining' => $this->event->seatsRemaining(),
            'ineligibilityReason' => $user ? $this->event->ineligibilityReason($user) : null,
        ]);
    }
}
