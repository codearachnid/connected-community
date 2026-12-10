@php($rows = collect($data['cards'] ?? [])->filter(fn ($card) => is_array($card) && filled($card['heading'] ?? null)))
@if ($rows->isNotEmpty())
    <section class="space-y-4">
        @if (filled($data['heading'] ?? null))
            <h2 class="text-2xl font-bold tracking-tight">{{ $data['heading'] }}</h2>
        @endif

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($rows as $card)
                @php($media = ($card['media_type'] ?? 'icon') === 'image' ? $page->blockMedia($card['key'] ?? '')->first() : null)
                @php($position = in_array($card['media_position'] ?? 'top', ['top', 'left', 'right', 'background'], true) ? $card['media_position'] : 'top')
                {{-- Background placement needs the photo; without one it degrades to top. --}}
                @php($isBackground = $position === 'background' && $media !== null)
                @php($position = $isBackground ? 'background' : ($media === null && $position === 'background' ? 'top' : $position))
                @php($hasMedia = $media !== null || ($card['media_type'] ?? 'icon') === 'icon')

                <article class="relative flex overflow-hidden rounded-2xl border shadow-sm {{ $isBackground && $media ? 'border-zinc-700' : 'border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900' }} {{ $position === 'left' ? 'flex-row' : ($position === 'right' ? 'flex-row-reverse' : 'flex-col') }}">
                    @if ($isBackground && $media)
                        <img src="{{ $media->hasGeneratedConversion('card') ? $media->getUrl('card') : $media->getUrl() }}"
                             alt="{{ $card['heading'] }}" loading="lazy"
                             class="absolute inset-0 size-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/80 via-zinc-950/50 to-zinc-950/30"></div>
                    @endif

                    @if ($hasMedia && ! $isBackground)
                        @if ($media)
                            <div class="{{ $position === 'top' ? 'aspect-[4/3] w-full' : 'w-32 shrink-0 sm:w-36' }} overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                                <img src="{{ $media->hasGeneratedConversion('card') ? $media->getUrl('card') : $media->getUrl() }}"
                                     alt="{{ $card['heading'] }}" loading="lazy" class="size-full object-cover">
                            </div>
                        @else
                            <div class="{{ $position === 'top' ? 'w-full p-5 pb-0' : 'flex w-28 shrink-0 items-center justify-center p-4 sm:w-32' }}">
                                <span class="{{ $position === 'top' ? 'inline-flex size-12' : 'size-10' }} items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-zinc-800 dark:text-brand-300">
                                    <x-dynamic-component :component="'heroicon-o-'.($card['icon'] ?? 'star')" class="size-6" />
                                </span>
                            </div>
                        @endif
                    @endif

                    <div class="relative z-10 flex flex-1 flex-col gap-2 p-5 {{ $isBackground ? 'min-h-48 justify-end text-white' : '' }}">
                        @if (filled($card['chip'] ?? null))
                            <span class="w-fit rounded-full {{ $isBackground ? 'bg-white/20 text-white' : 'bg-brand-50 text-brand-700 dark:bg-zinc-800 dark:text-brand-300' }} px-2.5 py-0.5 text-xs font-semibold">{{ $card['chip'] }}</span>
                        @endif
                        <h3 class="text-lg font-bold {{ $isBackground ? 'text-white' : 'text-zinc-900 dark:text-zinc-100' }}">{{ $card['heading'] }}</h3>
                        @if (filled($card['description'] ?? null))
                            <p class="text-sm leading-relaxed {{ $isBackground ? 'text-zinc-100' : 'text-zinc-600 dark:text-zinc-400' }}">{{ $card['description'] }}</p>
                        @endif
                        @if (filled($card['cta_label'] ?? null) && filled($card['cta_url'] ?? null))
                            <a href="{{ $card['cta_url'] }}"
                               class="mt-auto w-fit text-sm font-semibold {{ $isBackground ? 'text-white hover:text-zinc-200' : 'text-brand-700 hover:text-brand-800 dark:text-brand-300' }}">
                                {{ $card['cta_label'] }} <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
