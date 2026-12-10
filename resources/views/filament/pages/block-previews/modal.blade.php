<div class="space-y-2">
    <span class="inline-flex rounded-lg bg-primary-600 px-3 py-1 text-xs font-semibold text-white">{{ $trigger ?? 'Open modal' }}</span>
    <p class="text-xs text-gray-400">Opens a popup{{ filled($title ?? null) ? ' — '.$title : '' }}</p>
</div>
