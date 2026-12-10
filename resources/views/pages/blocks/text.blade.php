<div class="prose prose-stone max-w-none dark:prose-invert">
    {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($data['content'] ?? '')->toHtml() !!}
</div>
