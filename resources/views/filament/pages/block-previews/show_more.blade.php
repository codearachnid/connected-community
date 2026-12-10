<div class="relative">
    <div class="prose prose-sm max-w-none overflow-hidden" style="max-height: 5rem;">
        {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($content ?? '')->toHtml() !!}
    </div>
    <p class="mt-1 text-xs font-semibold text-primary-600">{{ $label ?? 'Show more' }}</p>
</div>
