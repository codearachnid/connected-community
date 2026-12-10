<div class="{{ ($style ?? 'tiles') === 'pills' ? 'flex flex-wrap justify-center' : 'grid grid-cols-2 sm:grid-cols-4' }} gap-2">
    @foreach (array_slice(array_values($items ?? []), 0, 4) as $item)
        <div class="rounded-lg border border-gray-200 p-2 text-center">
            <p class="text-lg font-bold text-primary-700">{{ $item['value'] ?? '—' }}{{ $item['suffix'] ?? '' }}</p>
            <p class="text-[10px] text-gray-500">{{ $item['label'] ?? '' }}</p>
        </div>
    @endforeach
    @if (empty($items)) <p class="col-span-full text-sm text-gray-400">No stats yet</p> @endif
</div>
