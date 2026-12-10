@php($tag = in_array($data['level'] ?? 'h2', ['h2', 'h3', 'h4'], true) ? $data['level'] : 'h2')
<div class="space-y-1">
    @if (filled($data['eyebrow'] ?? null))
        <p class="text-xs font-bold tracking-widest text-brand-600 uppercase dark:text-brand-300">{{ $data['eyebrow'] }}</p>
    @endif
    <{{ $tag }} class="{{ $tag === 'h2' ? 'text-2xl md:text-3xl' : ($tag === 'h3' ? 'text-xl md:text-2xl' : 'text-lg md:text-xl') }} font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
        {{ $data['text'] ?? '' }}
    </{{ $tag }}>
</div>
