@php($items = collect($data['items'] ?? [])
    ->filter(fn ($item) => is_array($item) && filled($item['label'] ?? null))
    ->map(fn (array $item) => ['label' => $item['label'], 'value' => (string) ($item['value'] ?? ''), 'suffix' => (string) ($item['suffix'] ?? '')])
    ->values())
@if ($items->isNotEmpty() && ($data['style'] ?? 'tiles') === 'pills')
    <section class="space-y-3 text-center">
        @if (filled($data['heading'] ?? null))
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $data['heading'] }}</h2>
        @endif
        <dl class="flex flex-wrap justify-center gap-2">
            @foreach ($items as $item)
                <div class="inline-flex items-baseline gap-2 rounded-full border border-brand-100 bg-brand-50 px-4 py-1.5 text-sm dark:border-zinc-700 dark:bg-zinc-800">
                    <dt class="text-brand-800 dark:text-zinc-300">{{ $item['label'] }}</dt>
                    <dd class="font-semibold tabular-nums text-brand-900 dark:text-brand-300">{{ $item['value'] }}{{ $item['suffix'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
@elseif ($items->isNotEmpty())
    <section class="space-y-4">
        @if (filled($data['heading'] ?? null))
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $data['heading'] }}</h2>
        @endif
        <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($items as $item)
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 text-center dark:border-zinc-700 dark:bg-zinc-900">
                    <dd class="text-3xl font-bold text-brand-700 dark:text-brand-300">{{ $item['value'] }}{{ $item['suffix'] }}</dd>
                    <dt class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $item['label'] }}</dt>
                </div>
            @endforeach
        </dl>
    </section>
@endif
