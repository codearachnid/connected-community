<div class="flex items-center gap-3">
    <span class="inline-flex rounded-lg bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700">Cards</span>
    <p class="text-xs text-gray-500">{{ ($count = count($cards ?? [])) ? $count.' '.str('card')->plural($count) : 'Dynamic cards' }}</p>
</div>
