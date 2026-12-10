@php($tones = ['info' => 'border-primary-400 bg-primary-50', 'success' => 'border-emerald-400 bg-emerald-50', 'warning' => 'border-amber-400 bg-amber-50'])
<div class="{{ $tones[$tone ?? 'info'] ?? $tones['info'] }} rounded-lg border-l-4 p-3">
    @if (filled($title ?? null))<p class="text-sm font-semibold">{{ $title }}</p>@endif
    <div class="prose prose-sm max-w-none">
        @if (filled($content ?? null)) {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($content)->toHtml() !!} @else <p class="text-sm text-gray-400">Empty callout</p> @endif
    </div>
</div>
