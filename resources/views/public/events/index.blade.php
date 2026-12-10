<x-layouts.public title="Events">
    <div class="py-8">
        <flux:heading size="xl" level="1">Events</flux:heading>

        <div class="mt-4 flex flex-wrap gap-2">
            <flux:button size="sm" :variant="$category ? 'ghost' : 'primary'" :href="route('events.index')" wire:navigate>All</flux:button>
            @foreach ($categories as $option)
                <flux:button size="sm" :variant="$category === $option ? 'primary' : 'ghost'" :href="route('events.index', ['category' => $option->value])" wire:navigate>
                    {{ $option->getLabel() }}
                </flux:button>
            @endforeach
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $event)
                <x-event-card :event="$event" />
            @empty
                <flux:text>No upcoming events in this category.</flux:text>
            @endforelse
        </div>

        <div class="mt-6">{{ $events->links() }}</div>
    </div>
</x-layouts.public>
