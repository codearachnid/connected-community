@php($media = $page->blockMedia($data['key'] ?? '')->first())
@if ($media)
    @php($responsive = $media->hasGeneratedConversion('large'))
    @php($largest = $responsive ? $media->responsiveImages('large')->files->sortByDesc(fn ($file) => $file->width())->first() : null)
    @php([$width, $sizes] = match ($data['size'] ?? 'full') {
        'medium' => ['mx-auto w-full md:w-2/3', '(min-width: 1024px) 600px, 100vw'],
        'small' => ['mx-auto w-full md:w-1/2', '(min-width: 1024px) 450px, 100vw'],
        default => ['w-full', '(min-width: 1024px) 900px, 100vw'],
    })
    <figure class="space-y-2 {{ $width }}">
        @if (filled($data['link'] ?? null))<a href="{{ $data['link'] }}">@endif
        <img src="{{ $responsive ? $media->getUrl('large') : $media->getUrl() }}"
             @if ($responsive && ($srcset = $media->getSrcset('large')) !== '') srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
             @if ($largest) width="{{ $largest->width() }}" height="{{ $largest->height() }}" @endif
             alt="{{ $data['alt'] ?? '' }}" loading="lazy" decoding="async" class="h-auto w-full rounded-2xl">
        @if (filled($data['link'] ?? null))</a>@endif
        @if (filled($data['caption'] ?? null))
            <figcaption class="text-center text-sm text-zinc-500 dark:text-zinc-400">{{ $data['caption'] }}</figcaption>
        @endif
    </figure>
@endif
