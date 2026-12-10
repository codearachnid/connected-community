{{-- Native <dialog>: showModal() traps focus, closes on Escape and returns focus to the trigger without a JS plugin. --}}
@php($key = 'modal-'.($data['key'] ?? \Illuminate\Support\Str::random(6)))
<div x-data>
    <button type="button"
            class="inline-flex items-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700"
            @click="$refs.dialog.showModal()" aria-haspopup="dialog">
        {{ $data['trigger'] ?? 'Open' }}
    </button>

    <dialog x-ref="dialog"
            class="m-auto w-full max-w-lg rounded-2xl bg-white p-6 text-zinc-800 shadow-2xl backdrop:bg-zinc-950/60 backdrop:backdrop-blur-sm dark:bg-zinc-900 dark:text-zinc-100"
            @click="$event.target === $el && $el.close()"
            @if (filled($data['title'] ?? null)) aria-labelledby="{{ $key }}-title" @else aria-label="{{ $data['trigger'] ?? 'Dialog' }}" @endif>
        <div class="flex items-start justify-between gap-4">
            @if (filled($data['title'] ?? null))
                <h3 id="{{ $key }}-title" class="text-lg font-bold text-zinc-900 dark:text-zinc-100">{{ $data['title'] }}</h3>
            @endif
            <button type="button" class="ml-auto text-zinc-400 transition hover:text-zinc-600 dark:hover:text-zinc-200" @click="$refs.dialog.close()" aria-label="Close">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="prose prose-sm mt-4 max-w-none dark:prose-invert">
            {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($data['content'] ?? '')->toHtml() !!}
        </div>
    </dialog>
</div>
