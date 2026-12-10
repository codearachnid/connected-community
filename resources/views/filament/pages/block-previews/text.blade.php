<div class="prose prose-sm max-w-none dark:prose-invert">
    @if (filled($content ?? null))
        {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($content)->toHtml() !!}
    @else
        <p class="text-gray-400">Empty text block</p>
    @endif
</div>
