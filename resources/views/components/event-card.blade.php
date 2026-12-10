@props(['event'])

<a href="{{ route('events.show', $event) }}" wire:navigate class="block">
    <flux:card class="h-full space-y-2 transition hover:border-accent">
        <div class="flex items-center gap-2">
            <flux:badge size="sm">{{ $event->category->getLabel() }}</flux:badge>
            @if ($event->members_only)
                <flux:badge size="sm" color="amber">Members</flux:badge>
            @endif
        </div>

        <flux:heading size="lg">{{ $event->title }}</flux:heading>

        <flux:text>
            {{ $event->starts_at->format('D, M j · g:i A') }}
            @if ($event->location)
                <br>{{ $event->location->name }}
            @endif
        </flux:text>

        <flux:text class="font-medium">{{ $event->priceLabel() }}</flux:text>
    </flux:card>
</a>
