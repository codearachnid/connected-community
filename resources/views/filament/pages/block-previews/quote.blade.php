<blockquote class="border-l-4 border-primary-400 pl-3">
    @if (filled($quote ?? null))
        <p class="text-sm italic text-stone-700 dark:text-stone-300">&ldquo;{{ Str::limit($quote, 160) }}&rdquo;</p>
        @if (filled($cite_name ?? null))<p class="mt-1 text-xs text-gray-500">— {{ $cite_name }}@if (filled($cite_role ?? null)), {{ $cite_role }}@endif</p>@endif
    @else
        <p class="text-sm text-gray-400">Empty quote</p>
    @endif
</blockquote>
