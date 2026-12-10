<div class="rounded-xl bg-primary-50 p-4 text-center">
    <p class="font-bold">{{ $heading ?? 'Call to action' }}</p>
    @if (filled($text ?? null))<p class="text-xs text-gray-600">{{ Str::limit($text, 120) }}</p>@endif
    <div class="mt-2 flex flex-wrap justify-center gap-2">
        @foreach (($buttons ?? []) as $button)
            @continue(empty($button['label']))
            <span class="rounded-lg bg-primary-600 px-3 py-1 text-xs font-semibold text-white">{{ $button['label'] }}</span>
        @endforeach
    </div>
</div>
