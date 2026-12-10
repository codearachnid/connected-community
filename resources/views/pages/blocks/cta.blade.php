@php($background = $data['background'] ?? 'brand')
@php($classes = match ($background) {
    'dark' => 'bg-brand-900 text-white',
    'accent' => 'bg-teal-600 text-white',
    'stone' => 'bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100',
    default => 'bg-brand-600 text-white',
})
@php($onDark = $background !== 'stone')
@if (($data['layout'] ?? 'standard') === 'condensed')
    {{-- Slim bar: icon, heading and text inline, buttons pushed right. --}}
    <section class="flex flex-col items-start gap-4 rounded-2xl px-5 py-4 sm:flex-row sm:items-center {{ $classes }}">
        @if (filled($data['icon'] ?? null))
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl {{ $onDark ? 'bg-white/15 text-white' : 'bg-white text-brand-600 dark:bg-zinc-900/60 dark:text-brand-300' }}">
                <x-dynamic-component :component="'heroicon-o-'.($data['icon'] ?? 'megaphone')" class="size-5" />
            </span>
        @endif
        <div class="min-w-0 flex-1 space-y-0.5">
            @if (filled($data['eyebrow'] ?? null))
                <p class="text-[11px] font-bold tracking-widest uppercase {{ $onDark ? 'text-brand-100' : 'text-brand-600 dark:text-brand-300' }}">{{ $data['eyebrow'] }}</p>
            @endif
            @if (filled($data['heading'] ?? null))
                <h2 class="text-base font-bold tracking-tight sm:text-lg">{{ $data['heading'] }}</h2>
            @endif
            @if (filled($data['text'] ?? null))
                <p class="text-sm {{ $onDark ? 'text-brand-50' : 'text-zinc-600 dark:text-zinc-300' }}">{{ $data['text'] }}</p>
            @endif
        </div>
        @if (! empty($data['buttons']))
            <div class="sm:ml-auto">
                @include('pages.blocks.buttons', ['data' => $data, 'onDark' => $onDark])
            </div>
        @endif
    </section>
@else
<section class="rounded-3xl px-6 py-12 text-center sm:px-12 {{ $classes }}">
    <div class="mx-auto max-w-2xl space-y-4">
        @if (filled($data['eyebrow'] ?? null))
            <p class="text-xs font-bold tracking-widest uppercase {{ $onDark ? 'text-brand-100' : 'text-brand-600 dark:text-brand-300' }}">{{ $data['eyebrow'] }}</p>
        @endif
        @if (filled($data['heading'] ?? null))
            <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $data['heading'] }}</h2>
        @endif
        @if (filled($data['text'] ?? null))
            <p class="{{ $onDark ? 'text-brand-50' : 'text-zinc-600 dark:text-zinc-300' }}">{{ $data['text'] }}</p>
        @endif
        @if (! empty($data['buttons']))
            @include('pages.blocks.buttons', ['data' => $data, 'onDark' => $onDark, 'align' => 'center'])
        @endif
    </div>
</section>
@endif
