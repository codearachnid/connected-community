@php($src = \App\Support\VideoEmbed::url($data['url'] ?? ''))
@if ($src)
    <figure class="space-y-2">
        <div class="overflow-hidden rounded-2xl bg-zinc-900">
            <iframe src="{{ $src }}" title="{{ $data['caption'] ?? 'Embedded video' }}"
                    class="aspect-video w-full" loading="lazy"
                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
        @if (filled($data['caption'] ?? null))
            <figcaption class="text-center text-sm text-zinc-500 dark:text-zinc-400">{{ $data['caption'] }}</figcaption>
        @endif
    </figure>
@endif
