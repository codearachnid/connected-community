<x-layouts.public title="News">
    <div class="max-w-3xl space-y-6 py-8">
        <flux:heading size="xl" level="1">News</flux:heading>

        @forelse ($announcements as $announcement)
            <a href="{{ route('news.show', $announcement) }}" wire:navigate class="block">
                <flux:card class="space-y-2 transition hover:border-accent">
                    <flux:text size="sm">{{ $announcement->published_at->format('M j, Y') }} · {{ $announcement->type->getLabel() }}</flux:text>
                    <flux:heading size="lg">{{ $announcement->title }}</flux:heading>
                    <flux:text>{{ $announcement->summary }}</flux:text>
                </flux:card>
            </a>
        @empty
            <flux:text>No news yet.</flux:text>
        @endforelse

        {{ $announcements->links() }}
    </div>
</x-layouts.public>
