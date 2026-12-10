<div class="space-y-0.5">
    @if (filled($eyebrow ?? null))<p class="text-[10px] font-bold tracking-widest text-primary-600 uppercase">{{ $eyebrow }}</p>@endif
    <p class="font-bold text-stone-900 dark:text-stone-100" style="font-size: {{ ($level ?? 'h2') === 'h2' ? '1.25rem' : (($level ?? 'h2') === 'h3' ? '1.1rem' : '1rem') }}">{{ $text ?? 'Untitled heading' }}</p>
</div>
