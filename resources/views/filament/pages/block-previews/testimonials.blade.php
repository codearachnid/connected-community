<div class="space-y-2">
    @if (filled($heading ?? null))<p class="text-sm font-bold">{{ $heading }}</p>@endif
    <div class="grid grid-cols-2 gap-2">
        @foreach (array_slice($quotes ?? [], 0, 4) as $q)
                <div class="rounded-lg border border-gray-200 p-2"><p class="text-xs italic">&ldquo;{{ Str::limit($q['quote'] ?? '', 80) }}&rdquo;</p><p class="mt-1 text-[10px] text-gray-500">{{ $q['name'] ?? '' }}</p></div>
        @endforeach
        @if (empty($quotes)) <p class="text-sm text-gray-400">No quotes yet</p> @endif
    </div>
</div>
