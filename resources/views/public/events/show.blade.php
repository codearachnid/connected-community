<x-layouts.public :title="$event->title">
    <div class="grid gap-8 py-8 lg:grid-cols-3">
        <article class="space-y-4 lg:col-span-2">
            <div class="flex items-center gap-2">
                <flux:badge size="sm">{{ $event->category->getLabel() }}</flux:badge>
                @if ($event->members_only)
                    <flux:badge size="sm" color="amber">Members only</flux:badge>
                @endif
            </div>

            <flux:heading size="xl" level="1">{{ $event->title }}</flux:heading>

            @if ($event->summary)
                <flux:text class="text-base">{{ $event->summary }}</flux:text>
            @endif

            <div class="space-y-4 leading-relaxed [&_a]:underline [&_ul]:list-disc [&_ul]:ps-6">
                {!! str($event->body)->sanitizeHtml() !!}
            </div>
        </article>

        <aside class="space-y-4">
            <flux:card class="space-y-3">
                <div>
                    <flux:subheading>When</flux:subheading>
                    <flux:text class="font-medium">
                        {{ $event->starts_at->format('l, F j, Y') }}<br>
                        {{ $event->starts_at->format('g:i A') }}@if ($event->ends_at) – {{ $event->ends_at->format('g:i A') }}@endif
                    </flux:text>
                </div>

                @if ($event->location)
                    <div>
                        <flux:subheading>Where</flux:subheading>
                        <flux:text class="font-medium">{{ $event->location->name }}</flux:text>
                        <flux:text>{{ $event->location->address }}</flux:text>
                    </div>
                @endif

                <div>
                    <flux:subheading>Cost</flux:subheading>
                    <flux:text class="font-medium">{{ $event->priceLabel() }}</flux:text>
                </div>

                @if ($event->stream_url)
                    <flux:button :href="$event->stream_url" target="_blank" icon="play" class="w-full">Watch the live stream</flux:button>
                @endif
            </flux:card>

            <livewire:event-registration :event="$event" />
        </aside>
    </div>
</x-layouts.public>
