@php($spans = ['quarter' => 'col-span-1', 'third' => 'col-span-1', 'half' => 'col-span-2', 'two-thirds' => 'col-span-3', 'three-quarters' => 'col-span-3', 'full' => 'col-span-4'])
<div class="rounded-xl border border-gray-200 p-3">
    <div class="grid grid-cols-4 gap-2">
        @foreach (($columns ?? []) as $column)
            <div class="{{ $spans[$column['data']['width'] ?? 'half'] ?? 'col-span-2' }} rounded-lg border border-dashed border-gray-300 px-2 py-3 text-center">
                <p class="text-xs font-semibold text-gray-500">{{ count($column['data']['blocks'] ?? []) }} block{{ count($column['data']['blocks'] ?? []) === 1 ? '' : 's' }}</p>
            </div>
        @endforeach
    </div>
    @if (empty($columns)) <p class="mt-2 text-center text-sm text-gray-400">No columns yet</p> @endif
</div>
