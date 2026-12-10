<figure class="border-l-4 border-brand-500 py-1 pl-5">
    <blockquote class="text-lg font-medium text-zinc-800 italic dark:text-zinc-200">
        &ldquo;{{ $data['quote'] ?? '' }}&rdquo;
    </blockquote>
    @if (filled($data['cite_name'] ?? null))
        <figcaption class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
            — <span class="font-semibold text-zinc-700 dark:text-zinc-300">{{ $data['cite_name'] }}</span>@if (filled($data['cite_role'] ?? null)), {{ $data['cite_role'] }}@endif
        </figcaption>
    @endif
</figure>
