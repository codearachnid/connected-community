<flux:card class="space-y-3">
    <flux:heading>Registration</flux:heading>

    @if ($event->capacity !== null)
        <flux:text>{{ $seatsRemaining }} of {{ $event->capacity }} seats left</flux:text>
    @endif

    @if ($this->registration?->state->holdsSeat())
        <flux:callout variant="success" icon="check-circle" heading="You're registered." />
        @if ($event->price_cents > 0 && ! $this->registration->paid_at)
            <flux:text size="sm">Payment of {{ $event->priceLabel() }} is due before the event.</flux:text>
        @endif
        <flux:button wire:click="cancel" wire:confirm="Cancel your registration?" variant="ghost" class="w-full">Cancel registration</flux:button>
    @elseif ($this->registration?->state->equals(\App\States\Registration\Waitlisted::class))
        <flux:callout icon="clock" heading="You're on the waitlist." text="We'll move you up automatically if a seat opens." />
        <flux:button wire:click="cancel" variant="ghost" class="w-full">Leave the waitlist</flux:button>
    @elseif (! $event->registration_open)
        <flux:text>No registration needed — just come along.</flux:text>
    @elseif (auth()->guest())
        <flux:button variant="primary" :href="route('filament.member.auth.login')" class="w-full">Sign in to register</flux:button>
    @elseif ($ineligibilityReason)
        <flux:callout variant="warning" icon="exclamation-triangle" :text="$ineligibilityReason" />
    @else
        <flux:button variant="primary" wire:click="register" class="w-full">
            {{ $event->hasSeatAvailable() ? 'Register' : 'Join the waitlist' }}
        </flux:button>
    @endif

    @error('registration')
        <flux:callout variant="danger" icon="x-circle" :text="$message" />
    @enderror
</flux:card>
