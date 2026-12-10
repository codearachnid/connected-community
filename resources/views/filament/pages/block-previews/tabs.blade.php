<div>
    <div class="flex flex-wrap gap-1">
        @foreach (array_slice($tabs ?? [], 0, 5) as $tab)
            <span class="rounded-md border border-gray-200 px-2 py-1 text-xs font-semibold">{{ $tab['label'] ?? 'Tab' }}</span>
        @endforeach
    </div>
    @if (empty($tabs)) <p class="text-sm text-gray-400">No tabs yet</p> @else <p class="mt-2 text-xs text-gray-400">Tabbed content</p> @endif
</div>
