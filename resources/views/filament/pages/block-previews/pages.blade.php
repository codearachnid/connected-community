<div class="flex items-center gap-3">
    <span class="inline-flex rounded-lg bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700">Page cards</span>
    <p class="text-xs text-gray-500">{{ ($source ?? 'filter') === 'picked' ? count($pages ?? []).' hand-picked' : 'Filtered selection' }}</p>
</div>
