@php($media = \Spatie\MediaLibrary\MediaCollections\Models\Media::query()->where('custom_properties->block', $key ?? '')->first())
<div class="space-y-1">
    @if ($media)
        <img src="{{ $media->getUrl('thumb') }}" alt="{{ $alt ?? '' }}" class="max-h-48 rounded-lg">
    @else
        <p class="text-sm text-gray-400">Image not uploaded yet</p>
    @endif
    @if (filled($caption ?? null))
        <p class="text-xs text-gray-500">{{ $caption }}</p>
    @endif
</div>
