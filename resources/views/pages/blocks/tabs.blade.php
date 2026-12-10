@php($key = $data['key'] ?? 'tabs')
@php($tabs = collect($data['tabs'] ?? [])->values()->map(fn ($tab, $i) => [
    'slug' => $key.'-'.\Illuminate\Support\Str::slug($tab['label'] ?? (string) $i),
    'label' => $tab['label'] ?? '',
    'content' => $tab['content'] ?? '',
]))
@php($slugs = $tabs->pluck('slug')->all())
<div x-data="{
        tabs: @js($slugs),
        tab: @js($slugs[0] ?? null),
        select(slug) { this.tab = slug; if (history.replaceState) history.replaceState(null, '', '#' + slug) },
        move(step) {
            const next = this.tabs[(this.tabs.indexOf(this.tab) + step + this.tabs.length) % this.tabs.length];
            this.select(next);
            this.$nextTick(() => this.$root.querySelector('#tab-' + next)?.focus());
        },
     }"
     x-init="if (tabs.includes(location.hash.slice(1))) tab = location.hash.slice(1)" x-cloak>
    <div class="flex flex-wrap gap-2" role="tablist">
        @foreach ($tabs as $tab)
            <button type="button" role="tab" id="tab-{{ $tab['slug'] }}" aria-controls="panel-{{ $tab['slug'] }}"
                    :aria-selected="tab === '{{ $tab['slug'] }}'" :tabindex="tab === '{{ $tab['slug'] }}' ? 0 : -1"
                    @click="select('{{ $tab['slug'] }}')"
                    @keydown.arrow-right.prevent="move(1)" @keydown.arrow-left.prevent="move(-1)"
                    @keydown.home.prevent="select(tabs[0])" @keydown.end.prevent="select(tabs[tabs.length - 1])"
                    class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $loop->first ? 'bg-brand-600 text-white' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800' }}"
                    :class="tab === '{{ $tab['slug'] }}' ? 'bg-brand-600 text-white' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800'">
                {{ $tab['label'] }}
            </button>
        @endforeach
    </div>
    @foreach ($tabs as $tab)
        <div id="panel-{{ $tab['slug'] }}" role="tabpanel" aria-labelledby="tab-{{ $tab['slug'] }}" tabindex="0" x-show="tab === '{{ $tab['slug'] }}'">
            <div class="prose prose-stone mt-4 max-w-none dark:prose-invert">
                {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($tab['content'])->toHtml() !!}
            </div>
        </div>
    @endforeach
</div>
