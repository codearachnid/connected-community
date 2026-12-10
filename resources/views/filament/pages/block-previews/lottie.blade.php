<div class="flex items-center justify-center rounded-lg border border-dashed border-gray-300 p-4">
    @if (filled($url ?? null))
        <p class="text-xs text-gray-500">Lottie animation ({{ $max_width ?? 320 }}px max)</p>
    @else
        <p class="text-sm text-gray-400">Paste a .json animation URL</p>
    @endif
</div>
