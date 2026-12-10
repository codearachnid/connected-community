<x-layouts.public :title="$page->seoTitle()">
    <x-slot:head>
        @if ($description = $page->seoDescription())
            <meta name="description" content="{{ $description }}">
            <meta property="og:description" content="{{ $description }}">
        @endif
        <meta property="og:title" content="{{ $page->seoTitle() }}">
        <link rel="canonical" href="{{ $page->url() }}">
        @if ($image = $page->blockImageUrl())
            <meta property="og:image" content="{{ $image }}">
        @endif
        @if ($page->noindex || ! $page->isPublished())
            <meta name="robots" content="noindex">
        @endif
    </x-slot:head>

    @unless ($page->isPublished())
        <flux:callout variant="warning" icon="eye" class="mt-6" heading="Draft preview — only community managers can see this page." />
    @endunless

    <article class="mx-auto {{ $page->isWide() ? 'max-w-6xl' : 'max-w-3xl' }} space-y-6 py-8">
        @unless (($page->blocks[0]['type'] ?? null) === 'hero')
            <flux:heading size="xl" level="1">{{ $page->title }}</flux:heading>
        @endunless
        <x-page-blocks :page="$page" />
    </article>
</x-layouts.public>
