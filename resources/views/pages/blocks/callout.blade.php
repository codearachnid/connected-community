@php
    $tones = [
        'info' => 'border-brand-400 bg-brand-50 dark:bg-zinc-800',
        'success' => 'border-emerald-400 bg-emerald-50 dark:bg-zinc-800',
        'warning' => 'border-amber-400 bg-amber-50 dark:bg-zinc-800',
    ];
    $icons = [
        'info' => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
        'success' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'warning' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
    ];
    $tone = $tones[$data['tone'] ?? 'info'] ?? $tones['info'];
@endphp
<div class="{{ $tone }} flex gap-3 rounded-2xl border-l-4 p-5">
    <svg class="mt-0.5 size-5 shrink-0 text-zinc-600 dark:text-zinc-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$data['tone'] ?? 'info'] ?? $icons['info'] }}"/>
    </svg>
    <div class="space-y-1">
        @if (filled($data['title'] ?? null))
            <p class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $data['title'] }}</p>
        @endif
        <div class="prose prose-sm max-w-none text-zinc-700 dark:prose-invert dark:text-zinc-300">
            {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($data['content'] ?? '')->toHtml() !!}
        </div>
    </div>
</div>
