@php
    $backgrounds = [
        'none' => '',
        'brand' => 'bg-brand-50 dark:bg-zinc-800',
        'accent' => 'bg-teal-50 dark:bg-zinc-800',
        'stone' => 'bg-zinc-100 dark:bg-zinc-800/60',
        'dark' => 'bg-brand-900',
    ];
    $paddings = [
        'compact' => 'p-4 md:p-6',
        'normal' => 'p-6 md:p-10',
        'spacious' => 'p-8 md:p-16',
    ];
    $spans = [
        'quarter' => 'md:col-span-3',
        'third' => 'md:col-span-4',
        'half' => 'md:col-span-6',
        'two-thirds' => 'md:col-span-8',
        'three-quarters' => 'md:col-span-9',
        'full' => 'md:col-span-12',
    ];
    $background = $backgrounds[$data['background'] ?? 'none'] ?? '';
    $padding = $paddings[$data['padding'] ?? 'normal'] ?? $paddings['normal'];
    $isDark = ($data['background'] ?? '') === 'dark';
@endphp
<section @if (filled($data['anchor'] ?? null)) id="{{ $data['anchor'] }}" @endif
         class="{{ \Illuminate\Support\Arr::toCssClasses([$background, $padding, 'rounded-3xl' => ($data['rounded'] ?? true) && $background !== '']) }}">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-12 md:gap-8 {{ $isDark ? 'dark' : '' }}">
        @foreach ($data['columns'] ?? [] as $column)
            <div class="{{ $spans[$column['data']['width'] ?? 'half'] ?? 'md:col-span-6' }}">
                <x-page-blocks :page="$page" :blocks="$column['data']['blocks'] ?? []" />
            </div>
        @endforeach
    </div>
</section>
