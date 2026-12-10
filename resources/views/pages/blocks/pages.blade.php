@php($pages = $page->blockPages($data))
@if ($pages->isNotEmpty())
    <section class="space-y-4">
        @if (!empty($data['heading']))
            <h2 class="text-2xl font-bold tracking-tight">{{ $data['heading'] }}</h2>
        @endif
        <div class="grid gap-6 sm:grid-cols-2">
            @foreach ($pages as $item)
                <article class="rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">
                    <h3 class="text-lg font-semibold">
                        <a href="{{ $item->url() }}" class="transition hover:text-brand-700 dark:hover:text-brand-300">{{ $item->title }}</a>
                    </h3>
                    @if ($summary = $item->summary())
                        <p class="mt-3 text-sm text-zinc-600 dark:text-zinc-400">{{ $summary }}</p>
                    @endif
                    <a href="{{ $item->url() }}" class="mt-4 inline-block text-sm font-semibold text-brand-700 hover:underline dark:text-brand-300">Read more →</a>
                </article>
            @endforeach
        </div>
    </section>
@endif
