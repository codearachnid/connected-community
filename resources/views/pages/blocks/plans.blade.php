@php($plans = \App\Models\MembershipPlan::query()->where('is_active', true)->orderBy('position')->get())
@php($ctaUrl = filled($data['cta_url'] ?? null) ? $data['cta_url'] : route('filament.member.auth.register'))
<div class="space-y-6">
    @if (filled($data['heading'] ?? null))
        <div class="space-y-1 text-center">
            @if (filled($data['eyebrow'] ?? null))
                <p class="text-xs font-bold tracking-widest text-brand-600 uppercase dark:text-brand-300">{{ $data['eyebrow'] }}</p>
            @endif
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 md:text-3xl dark:text-zinc-100">{{ $data['heading'] }}</h2>
            @if (filled($data['subheading'] ?? null))
                <p class="mx-auto max-w-2xl text-sm text-zinc-600 dark:text-zinc-400">{{ $data['subheading'] }}</p>
            @endif
        </div>
    @endif

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($plans as $plan)
            <div class="flex flex-col rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-zinc-100">{{ $plan->name }}</h3>
                @if (filled($plan->description))
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $plan->description }}</p>
                @endif
                <p class="mt-4 text-3xl font-bold text-zinc-900 dark:text-zinc-100">
                    ${{ number_format($plan->price_cents / 100, $plan->price_cents % 100 ? 2 : 0) }}<span class="text-sm font-normal text-zinc-500"> / year</span>
                </p>
                <p class="mt-4 flex-1 text-sm text-zinc-700 dark:text-zinc-300">
                    {{ $plan->hasUnlimitedShopAccess() ? 'Unlimited shop visits' : $plan->shop_visits_per_year.' shop visits a year' }}
                </p>
                <a href="{{ $ctaUrl }}" class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                    {{ $data['cta_label'] ?? 'Join' }}
                </a>
            </div>
        @endforeach
    </div>
</div>
