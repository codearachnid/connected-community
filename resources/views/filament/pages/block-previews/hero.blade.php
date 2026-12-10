<div class="rounded-xl bg-primary-600 p-4 text-white">
    @if (filled($eyebrow ?? null))<p class="text-[10px] font-bold tracking-widest uppercase opacity-80">{{ $eyebrow }}</p>@endif
    <p class="text-lg font-bold">{{ $title ?? 'Untitled hero' }}</p>
    @if (filled($subtitle ?? null))<p class="text-sm opacity-90">{{ Str::limit($subtitle, 120) }}</p>@endif
    <p class="mt-2 text-xs opacity-75">{{ collect([count($buttons ?? []) ? count($buttons).' '.Str::plural('button', count($buttons)) : null])->filter()->implode(' · ') ?: 'No buttons' }}</p>
</div>
