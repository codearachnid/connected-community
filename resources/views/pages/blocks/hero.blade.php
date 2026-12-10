{{-- First block on a standalone page: the hero carries the h1 and the page header is skipped (see pages/show). --}}
@php($media = $page->blockMedia($data['key'] ?? '')->first())
@php($tag = ($first ?? false) && true ? 'h1' : 'h2')
@php($center = ($data['align'] ?? 'center') === 'center')
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 to-brand-800 px-6 py-14 text-white sm:px-12 {{ $center ? 'text-center' : '' }}">
    @if ($media)
        <img src="{{ $media->hasGeneratedConversion('large') ? $media->getUrl('large') : $media->getUrl() }}" alt="" class="absolute inset-0 size-full object-cover" fetchpriority="high">
        <div class="absolute inset-0 bg-brand-900/60" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-2xl space-y-4 {{ $center ? 'mx-auto' : '' }}">
        @if (filled($data['eyebrow'] ?? null))
            <p class="text-xs font-bold tracking-widest text-brand-100 uppercase">{{ $data['eyebrow'] }}</p>
        @endif
        <{{ $tag }} class="text-3xl font-bold tracking-tight sm:text-4xl">{{ $data['title'] ?? '' }}</{{ $tag }}>
        @if (filled($data['subtitle'] ?? null))
            <p class="text-brand-50 sm:text-lg">{{ $data['subtitle'] }}</p>
        @endif
        @if (! empty($data['buttons']))
            @include('pages.blocks.buttons', ['data' => $data, 'onDark' => true, 'align' => $center ? 'center' : ''])
        @endif
    </div>
</section>
