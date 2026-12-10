@php($items = collect($data['quotes'] ?? [])->filter(fn ($quote) => is_array($quote) && filled($quote['quote'] ?? null)))
@if ($items->isNotEmpty())
    <div class="space-y-4">
        @if (filled($data['heading'] ?? null))
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $data['heading'] }}</h2>
        @endif
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
                <figure class="flex h-full flex-col justify-between gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <blockquote class="text-sm leading-relaxed text-zinc-700 dark:text-zinc-300">
                        <span class="text-teal-500">&ldquo;</span>{{ $item['quote'] }}<span class="text-teal-500">&rdquo;</span>
                    </blockquote>
                    <figcaption class="text-xs text-zinc-500 dark:text-zinc-400">
                        <span class="font-semibold text-zinc-800 dark:text-zinc-200">{{ $item['name'] ?? '' }}</span>@if (filled($item['role'] ?? null)) · {{ $item['role'] }}@endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
@endif
