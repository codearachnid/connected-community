@props(['page', 'blocks' => null])
<div class="space-y-8">
    @foreach ($blocks ?? $page->blocks ?? [] as $block)
        @includeIf('pages.blocks.'.$block['type'], ['page' => $page, 'data' => $block['data'] ?? [], 'first' => $loop->first && $blocks === null])
    @endforeach
</div>
