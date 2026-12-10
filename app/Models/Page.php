<?php

namespace App\Models;

use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;

/**
 * A block-built standalone page served at /{slug}. News stays with
 * Announcement; pages are the evergreen content (about, join, safety).
 */
#[Fillable(['user_id', 'title', 'slug', 'excerpt', 'meta_title', 'meta_description', 'noindex', 'blocks', 'status', 'published_at'])]
class Page extends Model implements HasMedia
{
    use Concerns\HasBlocks;

    /** @use HasFactory<PageFactory> */
    use HasFactory;

    /** Blocks that lay out in a grid and need the wide article container. */
    public const WIDE_BLOCKS = ['hero', 'cta', 'stats', 'cards', 'plans', 'testimonials', 'pages'];

    protected $attributes = [
        'blocks' => '[]',
        'status' => 'draft',
    ];

    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'noindex' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->registerBlockMediaCollection();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && (bool) $this->published_at?->isPast();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function url(): string
    {
        return route('pages.show', $this);
    }

    public function seoTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function seoDescription(): ?string
    {
        return $this->meta_description ?: $this->summary();
    }

    /** The excerpt, or the first paragraph of prose when none was written. */
    public function summary(): ?string
    {
        return filled($this->excerpt) ? $this->excerpt : $this->blockSummary();
    }

    /** Wide container for any grid block, or a section with more than one column. */
    public function isWide(): bool
    {
        foreach (self::WIDE_BLOCKS as $type) {
            if (self::blocksContainType($this->blocks ?? [], $type)) {
                return true;
            }
        }

        return collect($this->blocks ?? [])
            ->contains(fn (array $block) => $block['type'] === 'section' && count($block['data']['columns'] ?? []) > 1);
    }

    /** A slug not taken by another page or a registered route, suffixed -2, -3… when needed. */
    public static function uniqueSlug(string $base): string
    {
        $reserved = static::reservedSlugs();
        $slug = $base;

        for ($i = 2; in_array($slug, $reserved, true) || static::query()->where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    /**
     * First path segment of every registered route, so a page can never
     * shadow a real URL.
     *
     * @return array<int, string>
     */
    public static function reservedSlugs(): array
    {
        return collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => Str::before(ltrim($route->uri(), '/'), '/'))
            ->reject(fn (string $segment) => $segment === '' || str_starts_with($segment, '{'))
            ->unique()
            ->values()
            ->all();
    }
}
