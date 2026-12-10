<?php

namespace App\Models\Concerns;

use App\Models\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Block-builder storage for any model with a `blocks` json column: the
 * shared media collection, the per-block key bookkeeping and the orphan
 * pruning. Anything that builds blocks with the
 * same editor (PageResource\Support\Blocks) and render them through the
 * same partials. Only pages adopt it today; events or announcements can
 * opt in the same way.
 *
 * Using models must cast `blocks` to array and call
 * registerBlockMediaCollection() from registerMediaCollections().
 *
 * @property array<int, array{type: string, data: array<string, mixed>}> $blocks
 */
trait HasBlocks
{
    use InteractsWithMedia;

    /** Media collection shared by every image and gallery block; each media row carries the owning block key. */
    public const MEDIA_COLLECTION = 'blocks';

    public static function bootHasBlocks(): void
    {
        static::saved(fn (self $model) => $model->pruneOrphanedBlockMedia());
    }

    /**
     * Synchronous conversions: the database queue may have no worker
     * locally, and editors expect previews right after upload.
     */
    public function registerBlockMediaCollection(): void
    {
        $this->addMediaCollection(self::MEDIA_COLLECTION)
            ->registerMediaConversions(function () {
                $this->addMediaConversion('thumb')->nonQueued()->width(400)->height(300)->sharpen(5);
                $this->addMediaConversion('card')->nonQueued()->width(800)->height(600)->sharpen(5);
                $this->addMediaConversion('large')->nonQueued()->withResponsiveImages()->width(1600);
            });
    }

    /**
     * Media belonging to one block, in upload order.
     *
     * @return Collection<int, Media>
     */
    public function blockMedia(string $key): Collection
    {
        return $this->getMedia(self::MEDIA_COLLECTION)
            ->filter(fn (Media $media) => $media->getCustomProperty('block') === $key)
            ->values();
    }

    /**
     * Every media key in a block tree — blocks, section columns and
     * gallery rows all carry one under `key`.
     *
     * @param  array<string|int, mixed>  $node
     * @return array<int, string>
     */
    public static function blockKeys(array $node): array
    {
        $keys = [];

        foreach ($node as $name => $value) {
            if ($name === 'key' && is_string($value)) {
                $keys[] = $value;
            } elseif (is_array($value)) {
                array_push($keys, ...self::blockKeys($value));
            }
        }

        return $keys;
    }

    /**
     * Blocks removed in the editor leave their uploads behind; drop them.
     */
    public function pruneOrphanedBlockMedia(): void
    {
        $keys = array_unique(self::blockKeys($this->blocks ?? []));

        // Always read media fresh: a replica inherits the original's loaded
        // relation, and in-editor clones add rows after the form hydrated.
        $this->unsetRelation('media');

        $this->getMedia(self::MEDIA_COLLECTION)
            ->reject(fn (Media $media) => in_array($media->getCustomProperty('block'), $keys, true))
            ->each(fn (Media $media) => $media->delete());
    }

    /**
     * Every block of a type, including those inside section columns.
     *
     * @param  array<int, array{type: string, data: array<string, mixed>}>  $blocks
     * @return array<int, array{type: string, data: array<string, mixed>}>
     */
    public static function blocksOfType(array $blocks, string $type): array
    {
        $found = [];

        foreach ($blocks as $block) {
            if ($block['type'] === $type) {
                $found[] = $block;
            }

            if ($block['type'] === 'section') {
                foreach ($block['data']['columns'] ?? [] as $column) {
                    array_push($found, ...self::blocksOfType($column['data']['blocks'] ?? [], $type));
                }
            }
        }

        return $found;
    }

    /**
     * Whether any block (including inside section columns) is of a type.
     *
     * @param  array<int, array{type: string, data: array<string, mixed>}>  $blocks
     */
    public static function blocksContainType(array $blocks, string $type): bool
    {
        return self::blocksOfType($blocks, $type) !== [];
    }

    /**
     * First paragraph of prose anywhere in the block tree, trimmed to a
     * meta-description length, so a built page is never described by the
     * site default alone.
     */
    public function blockSummary(): ?string
    {
        foreach (['text', 'callout', 'show_more'] as $type) {
            foreach (self::blocksOfType($this->blocks ?? [], $type) as $block) {
                $text = Str::squish(strip_tags((string) ($block['data']['content'] ?? '')));

                if ($text !== '') {
                    return Str::limit($text, 160);
                }
            }
        }

        return null;
    }

    /**
     * Share image from the blocks themselves: the first hero or image block
     * that carries an upload, at card size once the conversion exists.
     */
    public function blockImageUrl(): ?string
    {
        foreach (['hero', 'image'] as $type) {
            foreach (self::blocksOfType($this->blocks ?? [], $type) as $block) {
                if ($media = $this->blockMedia((string) ($block['data']['key'] ?? ''))->first()) {
                    return $media->hasGeneratedConversion('card') ? $media->getUrl('card') : $media->getUrl();
                }
            }
        }

        return null;
    }

    /**
     * Pages for a `pages` block: either the hand-picked ids in their chosen
     * order, or a sort/limit filter. Only published pages, and never
     * the page the block sits on.
     *
     * @param  array<string, mixed>  $data
     * @return Collection<int, Page>
     */
    public function blockPages(array $data): Collection
    {
        $query = Page::published()
            ->with('author')
            ->when($this instanceof Page, fn ($query) => $query->whereKeyNot($this->getKey()));

        if (($data['source'] ?? 'filter') === 'picked') {
            $ids = array_map('intval', $data['pages'] ?? []);

            return $query->whereKey($ids)->get()->sortBy(fn (Page $page) => array_search($page->id, $ids, true))->values();
        }

        match ($data['sort'] ?? 'newest') {
            'title' => $query->orderBy('title'),
            'oldest' => $query->oldest('published_at'),
            default => $query->latest('published_at'),
        };

        return $query->limit(max(1, min(50, (int) ($data['limit'] ?? 6))))->get();
    }
}
