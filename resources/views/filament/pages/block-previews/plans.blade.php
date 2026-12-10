<div class="flex items-center gap-3">
    <span class="inline-flex rounded-lg bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700">Membership plans</span>
    <p class="text-xs text-gray-500">@php($count = \App\Models\MembershipPlan::query()->where('is_active', true)->count()){{ filled($heading ?? null) ? $heading : 'Live plan ladder' }} · {{ $count }} active {{ Str::plural('plan', $count) }}</p>
</div>
