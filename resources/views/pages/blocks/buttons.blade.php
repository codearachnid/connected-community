{{-- $onDark: light buttons for brand/dark backgrounds (hero, CTA). $align: 'center' to centre the row. --}}
@php($onDark = $onDark ?? false)
@php($align = $align ?? ($data['align'] ?? ''))
<div class="flex flex-wrap items-center gap-3 {{ ($align ?? '') === 'center' ? 'justify-center' : '' }}">
    @foreach ($data['buttons'] ?? [] as $button)
        @continue(empty($button['label'] ?? null) || empty($button['url'] ?? null))
        @php($style = match ($button['style'] ?? 'solid') {
            'outline' => $onDark ? 'border border-white/70 text-white hover:bg-white/10' : 'border border-brand-600 text-brand-700 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-zinc-800',
            'ghost' => $onDark ? 'text-white hover:bg-white/10' : 'text-brand-700 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-zinc-800',
            'chip' => $onDark ? 'rounded-full! border border-white/40 bg-white/10 px-4! py-2! font-medium! text-white hover:bg-white/20' : 'rounded-full! border border-brand-100 bg-brand-50 px-4! py-2! font-medium! text-brand-800 hover:border-brand-400 dark:border-zinc-700 dark:bg-zinc-800 dark:text-brand-300',
            default => $onDark ? 'bg-white text-brand-800 hover:bg-brand-50' : 'bg-brand-600 text-white hover:bg-brand-700',
        })
        @php($external = \Illuminate\Support\Str::startsWith($button['url'], ['http://', 'https://']) && ! \Illuminate\Support\Str::startsWith($button['url'], config('app.url')))
        <a href="{{ $button['url'] }}" @if ($external) target="_blank" rel="noopener" @endif
           class="inline-flex items-center gap-1.5 rounded-xl px-5 py-2.5 text-sm font-semibold transition {{ $style }}">{{ $button['label'] }}@if (($button['style'] ?? '') === 'chip')<span aria-hidden="true">›</span>@endif</a>
    @endforeach
</div>
