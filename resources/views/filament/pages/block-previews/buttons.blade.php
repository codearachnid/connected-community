<div class="flex flex-wrap gap-2 {{ ($align ?? '') === 'center' ? 'justify-center' : '' }}">
    @foreach (($buttons ?? []) as $button)
        @continue(empty($button['label']))
        <span class="{{ match ($button['style'] ?? 'solid') { 'solid' => 'bg-primary-600 text-white rounded-lg', 'chip' => 'bg-primary-50 text-primary-700 rounded-full', default => 'border border-primary-600 text-primary-600 rounded-lg' } }} px-3 py-1 text-xs font-semibold">{{ $button['label'] }}</span>
    @endforeach
    @if (empty($buttons)) <p class="text-sm text-gray-400">No buttons yet</p> @endif
</div>
