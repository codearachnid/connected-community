@php($clamp = match ($data['clamp'] ?? 'medium') {
    'short' => 'max-h-[200px]',
    'tall' => 'max-h-[450px]',
    default => 'max-h-[320px]',
})
<div x-data="{ expanded: false }" class="relative" x-cloak>
    <div class="prose prose-stone max-w-none overflow-hidden transition-[max-height] duration-300 dark:prose-invert"
         :class="[expanded ? 'max-h-none' : '{{ $clamp }}']">
        {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($data['content'] ?? '')->toHtml() !!}
    </div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white to-transparent transition-opacity dark:from-zinc-950"
         :class="expanded && 'opacity-0'"></div>
    <button type="button"
            class="pointer-events-auto relative mt-2 text-sm font-semibold text-brand-700 hover:underline dark:text-brand-300"
            @click="expanded = ! expanded"
            :text="expanded ? '{{ $data['collapse_label'] ?? 'Show less' }}' : '{{ $data['label'] ?? 'Show more' }}'">
        {{ $data['label'] ?? 'Show more' }}
    </button>
</div>
