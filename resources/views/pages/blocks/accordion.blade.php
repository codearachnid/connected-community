@php($key = $data['key'] ?? 'accordion')
<div class="divide-y divide-zinc-200 overflow-hidden rounded-2xl border border-zinc-200 dark:divide-zinc-700 dark:border-zinc-700"
     x-data="{ open: null }" x-cloak>
    @foreach ($data['items'] ?? [] as $index => $item)
        <div>
            <button type="button" id="{{ $key }}-q{{ $loop->index }}" aria-controls="{{ $key }}-a{{ $loop->index }}"
                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-zinc-900 transition hover:bg-zinc-50 dark:text-zinc-100 dark:hover:bg-zinc-800"
                    :aria-expanded="open === {{ $loop->index }}"
                    @click="open = open === {{ $loop->index }} ? null : {{ $loop->index }}">
                {{ $item['question'] ?? '' }}
                <svg class="size-4 shrink-0 text-zinc-400 transition-transform" :class="open === {{ $loop->index }} && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>
            <div id="{{ $key }}-a{{ $loop->index }}" role="region" aria-labelledby="{{ $key }}-q{{ $loop->index }}"
                 x-show="open === {{ $loop->index }}" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="prose prose-sm max-w-none px-5 pb-5 text-zinc-600 dark:prose-invert dark:text-zinc-300">
                    {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($item['answer'] ?? '')->toHtml() !!}
                </div>
            </div>
        </div>
    @endforeach
</div>
