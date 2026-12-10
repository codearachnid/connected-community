@switch($data['style'] ?? 'line')
    @case('dots')
        <div class="flex items-center justify-center gap-2 py-2" aria-hidden="true">
            <span class="size-1.5 rounded-full bg-zinc-300 dark:bg-zinc-600"></span>
            <span class="size-1.5 rounded-full bg-zinc-300 dark:bg-zinc-600"></span>
            <span class="size-1.5 rounded-full bg-zinc-300 dark:bg-zinc-600"></span>
        </div>
        @break
    @case('fade')
        <div class="h-px w-full bg-gradient-to-r from-transparent via-zinc-300 to-transparent dark:via-zinc-600" aria-hidden="true"></div>
        @break
    @default
        <hr class="border-zinc-200 dark:border-zinc-700">
@endswitch
