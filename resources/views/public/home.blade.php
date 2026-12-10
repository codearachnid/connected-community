<x-layouts.public>
    <section class="py-10">
        <flux:heading size="xl" level="1">{{ config('app.name') }}</flux:heading>
        <flux:text class="mt-2 max-w-2xl text-base">
            Classes, open shop, meetings and service projects — a community of makers learning from each other.
        </flux:text>
        <div class="mt-6 flex gap-3">
            <flux:button variant="primary" :href="route('events.index')" wire:navigate>See upcoming events</flux:button>
            @guest
                <flux:button :href="route('filament.member.auth.register')">Become a member</flux:button>
            @endguest
        </div>
    </section>

    <section class="py-6">
        <div class="mb-4 flex items-end justify-between">
            <flux:heading size="lg" level="2">Upcoming events</flux:heading>
            <flux:link :href="route('events.index')" wire:navigate>All events</flux:link>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($events as $event)
                <x-event-card :event="$event" />
            @empty
                <flux:text>No upcoming events yet.</flux:text>
            @endforelse
        </div>
    </section>

    <section class="py-6">
        <div class="mb-4 flex items-end justify-between">
            <flux:heading size="lg" level="2">News</flux:heading>
            <flux:link :href="route('news.index')" wire:navigate>All news</flux:link>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            @foreach ($announcements as $announcement)
                <a href="{{ route('news.show', $announcement) }}" wire:navigate>
                    <flux:card class="h-full space-y-2 transition hover:border-accent">
                        <flux:text size="sm">{{ $announcement->published_at->format('M j, Y') }} · {{ $announcement->type->getLabel() }}</flux:text>
                        <flux:heading>{{ $announcement->title }}</flux:heading>
                        <flux:text>{{ $announcement->summary }}</flux:text>
                    </flux:card>
                </a>
            @endforeach
        </div>
    </section>
</x-layouts.public>
