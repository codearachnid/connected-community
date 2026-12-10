<x-layouts.public :title="$announcement->title">
    <article class="max-w-3xl space-y-4 py-8">
        <flux:text size="sm">{{ $announcement->published_at->format('F j, Y') }} · {{ $announcement->type->getLabel() }}</flux:text>
        <flux:heading size="xl" level="1">{{ $announcement->title }}</flux:heading>

        <div class="space-y-4 leading-relaxed [&_a]:underline [&_ul]:list-disc [&_ul]:ps-6">
            {!! str($announcement->body)->sanitizeHtml() !!}
        </div>
    </article>
</x-layouts.public>
