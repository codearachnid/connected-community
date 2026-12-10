@php($media = collect($data['items'] ?? [])
    ->map(fn (array $row) => ['media' => $page->blockMedia($row['key'] ?? '')->first(), 'alt' => $row['alt'] ?? '', 'caption' => $row['caption'] ?? ''])
    ->filter(fn (array $row) => $row['media'] !== null))
@if ($media->isNotEmpty())
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
        @foreach ($media as $row)
            <figure class="space-y-1">
                <a href="{{ $row['media']->getUrl() }}" target="_blank" rel="noopener">
                    <img src="{{ $row['media']->hasGeneratedConversion('card') ? $row['media']->getUrl('card') : $row['media']->getUrl() }}"
                         alt="{{ $row['alt'] }}" loading="lazy" class="aspect-[4/3] w-full rounded-xl object-cover">
                </a>
                @if (filled($row['caption']))
                    <figcaption class="text-center text-xs text-zinc-500 dark:text-zinc-400">{{ $row['caption'] }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>
@endif
