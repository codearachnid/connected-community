@php($keys = collect($items ?? [])->pluck('key')->filter()->whenEmpty(fn ($keys) => $keys->push($key ?? '')))
@php($media = \Spatie\MediaLibrary\MediaCollections\Models\Media::query()->whereIn('custom_properties->block', $keys->all())->orderBy('order_column')->get()->sortBy(fn ($item) => $keys->search($item->getCustomProperty('block')))->values())
@if ($media->isNotEmpty())
    <div class="flex flex-wrap gap-2">
        @foreach ($media as $item)
            <img src="{{ $item->getUrl('thumb') }}" alt="" class="size-20 rounded-lg object-cover">
        @endforeach
    </div>
@else
    <p class="text-sm text-gray-400">Gallery is empty</p>
@endif
