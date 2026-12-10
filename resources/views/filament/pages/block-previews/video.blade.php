@php($src = $url ? \App\Support\VideoEmbed::url($url) : null)
@if ($src)
    <div class="overflow-hidden rounded-lg"><iframe src="{{ $src }}" class="aspect-video w-full" loading="lazy"></iframe></div>
@else
    <p class="text-sm text-gray-400">Paste a YouTube or Vimeo URL</p>
@endif
