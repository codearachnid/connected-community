<div class="space-y-1">
    @foreach (array_slice($items ?? [], 0, 4) as $item)
        <div class="rounded-lg border border-gray-200 px-3 py-2">
            <p class="text-sm font-semibold">{{ $item['question'] ?? 'Untitled question' }}</p>
            <p class="text-xs text-gray-500">Expandable answer</p>
        </div>
    @endforeach
    @if (empty($items)) <p class="text-sm text-gray-400">No questions yet</p> @endif
</div>
