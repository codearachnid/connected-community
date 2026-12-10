<div class="flex items-center justify-center py-2">
    @if (($style ?? 'line') === 'dots')
        <span class="text-gray-400">• • •</span>
    @else
        <div class="w-full border-t border-gray-200 {{ ($style ?? 'line') === 'fade' ? 'opacity-50' : '' }}"></div>
    @endif
</div>
