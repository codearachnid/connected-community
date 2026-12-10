<?php

namespace App\Filament\Community\Resources\Pages\Support;

use App\Models\Page;
use App\Support\VideoEmbed;
use Filament\Actions\Action;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * The page builder's block library — every block's editor schema lives here.
 * Frontend partials follow the pages.blocks.{type} convention.
 */
class Blocks
{
    /** Absolute http(s) URLs, plus site-relative paths, #anchors, mailto: and tel:. */
    public const LINK_RULE = 'regex:/^(https?:\/\/\S+|\/\S*|#\S*|mailto:\S+|tel:\S+)$/i';

    /** Blocks that may appear at the page's top level. */
    public static function all(): array
    {
        return [...self::layout(), ...self::content()];
    }

    /** @return array<int, Block> */
    public static function layout(): array
    {
        return [self::section()];
    }

    /** @return array<int, Block> */
    public static function content(): array
    {
        return [
            self::hero(),
            self::heading(),
            self::text(),
            self::image(),
            self::gallery(),
            self::buttons(),
            self::cta(),
            self::video(),
            self::quote(),
            self::callout(),
            self::accordion(),
            self::tabs(),
            self::showMore(),
            self::testimonials(),
            self::stats(),
            self::modal(),
            self::lottie(),
            self::spacer(),
            self::divider(),
            self::cards(),
            self::plans(),
            self::pages(),
        ];
    }

    /**
     * Every builder — the page's top level and the ones nested inside
     * section columns — shares this chrome. The top level shows previews;
     * nested builders already live inside the section's edit modal, so
     * they show collapsed, labelled forms rather than stacking modals.
     *
     * @param  array<int, Block>  $blocks
     */
    public static function builder(string $name, array $blocks, bool $previews = false, bool $collapsed = true): Builder
    {
        return Builder::make($name)
            ->blocks($blocks)
            ->addActionLabel('Add block')
            ->blockPickerColumns(3)
            ->blockPickerWidth('2xl')
            ->blockIcons()
            ->blockNumbers(false)
            ->blockPreviews($previews)
            ->collapsible()
            ->collapsed($collapsed)
            ->cloneable()
            ->cloneAction(fn (Action $action) => $action->action(fn (array $arguments, Builder $component) => self::cloneItem($component, $arguments['item'])))
            ->partiallyRenderAfterActionsCalled();
    }

    /** Collapsed block headers show a snippet of their content so a page stays scannable. */
    public static function itemLabel(string $type, ?string $snippet): string
    {
        $snippet = Str::squish((string) $snippet);

        return $snippet === '' ? $type : $type.': '.Str::limit($snippet, 60);
    }

    /**
     * Filament's clone copies raw state verbatim, which would make two
     * blocks share one media key; give the copy fresh keys and its own
     * media rows instead.
     */
    protected static function cloneItem(Builder $component, string $item): void
    {
        // Block-owning records copy their uploads; anything else clones
        // the block state alone.
        $record = $component->getRecord();
        $owner = $record instanceof HasMedia ? $record : null;

        $items = $component->getRawState();
        $clone = self::rekey($items[$item], $owner, $owner);

        if ($uuid = $component->generateUuid()) {
            $items[$uuid] = $clone;
        } else {
            $items[] = $clone;
        }

        $component->rawState($items);
        $component->collapsed(false, shouldMakeComponentCollapsible: false);
        $component->callAfterStateUpdated();
        $component->shouldPartiallyRenderAfterActionsCalled() ? $component->partiallyRender() : null;
    }

    /**
     * Give every keyed node in a block subtree (blocks, section columns,
     * gallery rows) a fresh key. Media hanging off the old key is copied
     * from $source onto $target under the new key — the same record for an
     * in-editor clone, the replica when duplicating a page — and the
     * upload field is pointed at the copies. Without a source there is
     * nothing to copy, so upload fields are emptied.
     *
     * @param  array<string|int, mixed>  $node
     * @return array<string|int, mixed>
     */
    public static function rekey(array $node, ?HasMedia $source = null, ?HasMedia $target = null): array
    {
        if (is_string($node['key'] ?? null)) {
            $old = $node['key'];
            $node['key'] = (string) Str::uuid();
            $copies = $source && $target ? self::copyMedia($source, $target, $old, $node['key']) : [];

            // Media rows are keyed by `key`; the upload field, when the node
            // carries one, is repointed at the copies so a save keeps them.
            foreach (['image', 'images'] as $field) {
                if (array_key_exists($field, $node)) {
                    $node[$field] = $copies;
                }
            }
        }

        foreach ($node as $name => $value) {
            if (is_array($value)) {
                $node[$name] = self::rekey($value, $source, $target);
            }
        }

        return $node;
    }

    /**
     * @return array<string, string> upload state for the copies (uuid => uuid)
     */
    protected static function copyMedia(HasMedia $source, HasMedia $target, string $from, string $to): array
    {
        $copies = $source->blockMedia($from)
            ->map(fn (Media $media) => tap(
                $media->copy($target, Page::MEDIA_COLLECTION),
                fn (Media $copy) => $copy->setCustomProperty('block', $to)->save(),
            ));

        // The target's cached media relation predates the copies.
        $target->unsetRelation('media');

        return $copies
            ->mapWithKeys(fn (Media $copy) => [$copy->uuid => $copy->uuid])
            ->all();
    }

    public static function section(): Block
    {
        return Block::make('section')
            ->label(fn (?array $state) => self::itemLabel('Section', $state === null ? null : trim(
                (self::layouts()[$state['layout'] ?? 'halves'] ?? '').(filled($state['anchor'] ?? null) ? ' · #'.$state['anchor'] : '')
            )))
            ->icon('heroicon-o-table-cells')
            ->schema([
                self::blockKey(),
                Select::make('layout')
                    ->options(self::layouts())
                    ->default('halves')
                    ->live()
                    ->partiallyRenderComponentsAfterStateUpdated(['columns'])
                    ->afterStateUpdated(fn (Set $set, Get $get, ?string $state) => $set('columns', self::applyLayout($get('columns') ?? [], $state)))
                    ->helperText('Sets how many columns the section has and how wide each one is. Existing columns keep their blocks; extra columns are left untouched.')
                    ->columnSpanFull(),
                Select::make('background')
                    ->options([
                        'none' => 'None',
                        'brand' => 'Brand tint',
                        'accent' => 'Accent tint',
                        'stone' => 'Stone tint',
                        'dark' => 'Dark',
                    ])
                    ->default('none')
                    ->columnSpan(1),
                Select::make('padding')
                    ->options(['compact' => 'Compact', 'normal' => 'Normal', 'spacious' => 'Spacious'])
                    ->default('normal')
                    ->columnSpan(1),
                Toggle::make('rounded')->label('Rounded corners')->default(true),
                TextInput::make('anchor')
                    ->label('Anchor ID')
                    ->maxLength(64)
                    ->regex('/^[a-z0-9-]+$/')
                    ->helperText('Optional lowercase id, e.g. pricing, so links can jump here (#pricing).')
                    ->columnSpan(1),
                self::builder('columns', [self::column()], collapsed: false)
                    ->addActionLabel('Add column')
                    ->default(fn () => [
                        ['type' => 'column', 'data' => self::columnDefaults()],
                        ['type' => 'column', 'data' => self::columnDefaults()],
                    ])
                    ->columnSpanFull()
                    ->label('Columns')
                    ->helperText('Add columns, pick each width, then drop blocks inside.'),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.section');
    }

    public static function column(): Block
    {
        return Block::make('column')
            ->label(fn (?array $state) => $state === null ? 'Column' : 'Column · '.(self::widths()[$state['width'] ?? 'half'] ?? '').' · '.count($state['blocks'] ?? []).' '.Str::plural('block', count($state['blocks'] ?? [])))
            ->icon('heroicon-o-rectangle-group')
            ->schema([
                self::blockKey(),
                Select::make('width')
                    ->options(self::widths())
                    ->default('half')
                    ->columnSpan(1),
                self::builder('blocks', self::content())
                    ->columnSpanFull()
                    ->label('Blocks in this column'),
            ])
            ->columns(2);
    }

    /** @return array<string, string> */
    public static function widths(): array
    {
        return [
            'quarter' => '¼ width',
            'third' => '⅓ width',
            'half' => '½ width',
            'two-thirds' => '⅔ width',
            'three-quarters' => '¾ width',
            'full' => 'Full width',
        ];
    }

    /**
     * Common column splits offered at the section level so editors don't
     * have to set widths column by column.
     *
     * @return array<string, string>
     */
    public static function layouts(): array
    {
        return [
            'one' => 'Single column',
            'halves' => '2 columns · ½ + ½',
            'thirds' => '3 columns · ⅓ each',
            'sidebar-left' => '2 columns · ⅓ + ⅔ (sidebar left)',
            'sidebar-right' => '2 columns · ⅔ + ⅓ (sidebar right)',
            'quarters' => '4 columns · ¼ each',
        ];
    }

    /**
     * Apply a layout preset: existing columns (in order) get the preset's
     * widths, missing columns are appended empty, extra columns are kept
     * as-is so content is never silently dropped.
     *
     * @param  array<int, mixed>  $columns
     * @return array<int, array<string, mixed>>
     */
    public static function applyLayout(array $columns, ?string $layout): array
    {
        $columns = self::normalizeColumns($columns);
        $widths = match ($layout) {
            'one' => ['full'],
            'thirds' => ['third', 'third', 'third'],
            'sidebar-left' => ['third', 'two-thirds'],
            'sidebar-right' => ['two-thirds', 'third'],
            'quarters' => ['quarter', 'quarter', 'quarter', 'quarter'],
            default => ['half', 'half'],
        };

        foreach ($widths as $index => $width) {
            if (array_key_exists($index, $columns)) {
                $columns[$index]['data']['width'] = $width;
            } else {
                $columns[] = ['type' => 'column', 'data' => [...self::columnDefaults(), 'width' => $width]];
            }
        }

        return array_values($columns);
    }

    /**
     * The builder's browser runtime keeps items uuid-keyed
     * ([{uuid: {type, data}}]) while form fills use the plain list shape;
     * accept both so layout presets behave identically everywhere.
     *
     * @param  array<int, mixed>  $columns
     * @return array<int, array<string, mixed>>
     */
    public static function normalizeColumns(array $columns): array
    {
        $normalized = [];

        foreach ($columns as $item) {
            if (is_array($item) && isset($item['type'], $item['data'])) {
                $normalized[] = $item;

                continue;
            }

            foreach (is_array($item) ? $item : [] as $inner) {
                if (is_array($inner) && isset($inner['type'], $inner['data'])) {
                    $normalized[] = $inner;
                }
            }
        }

        return $normalized;
    }

    /** @return array<string, mixed> */
    public static function columnDefaults(): array
    {
        return ['key' => (string) Str::uuid(), 'width' => 'half', 'blocks' => []];
    }

    public static function heading(): Block
    {
        return Block::make('heading')
            ->label(fn (?array $state) => self::itemLabel('Heading', $state['text'] ?? null))
            ->icon('heroicon-o-bars-3')
            ->schema([
                self::blockKey(),
                TextInput::make('eyebrow')->label('Eyebrow label')->maxLength(60)->columnSpan(1),
                TextInput::make('text')->required()->maxLength(120)->columnSpan(1),
                Select::make('level')->options(['h2' => 'Heading 2', 'h3' => 'Heading 3', 'h4' => 'Heading 4'])->default('h2')->columnSpan(1),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.heading');
    }

    public static function text(): Block
    {
        return Block::make('text')
            ->label(fn (?array $state) => self::itemLabel('Text', is_string($state['content'] ?? null) ? strip_tags($state['content']) : null))
            ->icon('heroicon-o-bars-3-bottom-left')
            ->schema([
                self::blockKey(),
                RichEditor::make('content')->required()->hiddenLabel(),
            ])
            ->preview('filament.pages.block-previews.text');
    }

    public static function image(): Block
    {
        return Block::make('image')
            ->label(fn (?array $state) => self::itemLabel('Image', $state['alt'] ?? $state['caption'] ?? null))
            ->icon('heroicon-o-photo')
            ->schema([
                self::blockKey(),
                self::blockUpload('image')->required()->columnSpanFull(),
                TextInput::make('alt')
                    ->label('Alt text')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Describe the image for screen readers and search engines.'),
                TextInput::make('caption')->maxLength(255),
                self::link('link', 'Link (optional)'),
                Select::make('size')
                    ->options(['full' => 'Full width', 'medium' => '⅔ width, centred', 'small' => '½ width, centred'])
                    ->default('full'),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.image');
    }

    public static function gallery(): Block
    {
        return Block::make('gallery')
            ->label(fn (?array $state) => self::itemLabel('Gallery', ($count = count($state['items'] ?? [])) ? $count.' '.Str::plural('image', $count) : null))
            ->icon('heroicon-s-squares-2x2')
            ->schema([
                self::blockKey(),
                Repeater::make('items')
                    ->hiddenLabel()
                    ->schema([
                        self::blockKey(),
                        self::blockUpload('image')->required()->columnSpanFull(),
                        TextInput::make('alt')->label('Alt text')->required()->maxLength(255),
                        TextInput::make('caption')->maxLength(255),
                    ])
                    ->columns(2)
                    ->reorderable()
                    ->collapsible()
                    ->itemLabel(fn (array $state) => $state['alt'] ?? null)
                    ->addActionLabel('Add image')
                    ->columnSpanFull(),
            ])
            ->preview('filament.pages.block-previews.gallery');
    }

    public static function buttons(): Block
    {
        return Block::make('buttons')
            ->label(fn (?array $state) => self::itemLabel('Buttons', collect($state['buttons'] ?? [])->pluck('label')->filter()->implode(' · ')))
            ->icon('heroicon-o-cursor-arrow-rays')
            ->schema([
                self::blockKey(),
                Select::make('align')->options(['' => 'Left', 'center' => 'Center'])->default(''),
                self::buttonsRepeater()->default(fn () => [['label' => '', 'url' => '', 'style' => 'solid']]),
            ])
            ->preview('filament.pages.block-previews.buttons');
    }

    public static function video(): Block
    {
        return Block::make('video')
            ->label(fn (?array $state) => self::itemLabel('Video', $state['caption'] ?? $state['url'] ?? null))
            ->icon('heroicon-o-play-circle')
            ->schema([
                self::blockKey(),
                TextInput::make('url')
                    ->label('YouTube or Vimeo URL')
                    ->required()
                    ->rules([new VideoEmbed])
                    ->url()
                    ->columnSpan(1),
                TextInput::make('caption')->maxLength(255)->columnSpan(1),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.video');
    }

    public static function quote(): Block
    {
        return Block::make('quote')
            ->label(fn (?array $state) => self::itemLabel('Pull quote', $state['quote'] ?? null))
            ->icon('heroicon-o-chat-bubble-left-ellipsis')
            ->schema([
                self::blockKey(),
                Textarea::make('quote')->rows(3)->required()->maxLength(600)->columnSpanFull(),
                TextInput::make('cite_name')->label('Cited name')->maxLength(120)->columnSpan(1),
                TextInput::make('cite_role')->label('Cited role')->maxLength(120)->columnSpan(1),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.quote');
    }

    public static function callout(): Block
    {
        return Block::make('callout')
            ->label(fn (?array $state) => self::itemLabel('Callout', $state['title'] ?? null))
            ->icon('heroicon-o-exclamation-circle')
            ->schema([
                self::blockKey(),
                Select::make('tone')->options(['info' => 'Info', 'success' => 'Success', 'warning' => 'Warning'])->default('info')->columnSpan(1),
                TextInput::make('title')->maxLength(120)->columnSpan(1),
                RichEditor::make('content')->required()->hiddenLabel()->columnSpanFull(),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.callout');
    }

    public static function accordion(): Block
    {
        return Block::make('accordion')
            ->label(fn (?array $state) => self::itemLabel('Accordion', ($count = count($state['items'] ?? [])) ? $count.' · '.(Arr::first($state['items'])['question'] ?? '') : null))
            ->icon('heroicon-o-chevron-double-down')
            ->schema([
                self::blockKey(),
                Repeater::make('items')
                    ->hiddenLabel()
                    ->schema([
                        TextInput::make('question')->required()->maxLength(200),
                        RichEditor::make('answer')->required(),
                    ])
                    ->reorderable()
                    ->collapsible()
                    ->itemLabel(fn (array $state) => $state['question'] ?? null)
                    ->columnSpanFull(),
            ])
            ->preview('filament.pages.block-previews.accordion');
    }

    public static function tabs(): Block
    {
        return Block::make('tabs')
            ->label(fn (?array $state) => self::itemLabel('Tabs', collect($state['tabs'] ?? [])->pluck('label')->filter()->implode(' · ')))
            ->icon('heroicon-o-rectangle-stack')
            ->schema([
                self::blockKey(),
                Repeater::make('tabs')
                    ->hiddenLabel()
                    ->schema([
                        TextInput::make('label')->required()->maxLength(60),
                        RichEditor::make('content')->required(),
                    ])
                    ->reorderable()
                    ->collapsible()
                    ->itemLabel(fn (array $state) => $state['label'] ?? null)
                    ->columnSpanFull(),
            ])
            ->preview('filament.pages.block-previews.tabs');
    }

    public static function showMore(): Block
    {
        return Block::make('show_more')
            ->label(fn (?array $state) => self::itemLabel('Show more', is_string($state['content'] ?? null) ? strip_tags($state['content']) : null))
            ->icon('heroicon-o-ellipsis-horizontal-circle')
            ->schema([
                self::blockKey(),
                RichEditor::make('content')->required()->hiddenLabel()->columnSpanFull(),
                TextInput::make('label')->label('Toggle label')->maxLength(40)->default('Show more')->columnSpan(1),
                Select::make('clamp')->label('Collapsed height')
                    ->options(['short' => 'Short (~200px)', 'medium' => 'Medium (~320px)', 'tall' => 'Tall (~450px)'])
                    ->default('medium')
                    ->columnSpan(1),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.show_more');
    }

    public static function modal(): Block
    {
        return Block::make('modal')
            ->label(fn (?array $state) => self::itemLabel('Modal', $state['trigger'] ?? $state['title'] ?? null))
            ->icon('heroicon-o-window')
            ->schema([
                self::blockKey(),
                TextInput::make('trigger')->label('Trigger button label')->required()->maxLength(60)->columnSpan(1),
                TextInput::make('title')->maxLength(120)->columnSpan(1),
                RichEditor::make('content')->required()->hiddenLabel()->columnSpanFull(),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.modal');
    }

    public static function lottie(): Block
    {
        return Block::make('lottie')
            ->label(fn (?array $state) => self::itemLabel('Lottie', is_string($state['url'] ?? null) ? basename(parse_url($state['url'], PHP_URL_PATH) ?: '') : null))
            ->icon('heroicon-o-sparkles')
            ->schema([
                self::blockKey(),
                TextInput::make('url')
                    ->label('Animation JSON URL (.json)')
                    ->required()
                    ->url()
                    ->regex('/\.json(\?.*)?$/i')
                    ->columnSpan(1),
                TextInput::make('max_width')->label('Max width (px)')->numeric()->minValue(80)->maxValue(1200)->default(320)->columnSpan(1),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.lottie');
    }

    public static function spacer(): Block
    {
        return Block::make('spacer')
            ->label('Spacer')
            ->icon('heroicon-o-arrows-pointing-out')
            ->schema([
                self::blockKey(),
                Select::make('height')->options(['sm' => 'Small', 'md' => 'Medium', 'lg' => 'Large', 'xl' => 'Extra large'])->default('md'),
            ])
            ->preview('filament.pages.block-previews.spacer');
    }

    public static function divider(): Block
    {
        return Block::make('divider')
            ->label('Divider')
            ->icon('heroicon-o-minus')
            ->schema([
                self::blockKey(),
                Select::make('style')->options(['line' => 'Line', 'dots' => 'Dots', 'fade' => 'Fade'])->default('line'),
            ])
            ->preview('filament.pages.block-previews.divider');
    }

    /**
     * Free-form dynamic cards: icon or photo (top/left/right/background),
     * optional chip above the heading, excerpt and a custom CTA.
     */
    public static function cards(): Block
    {
        return Block::make('cards')
            ->label(fn (?array $state) => self::itemLabel('Cards', ($count = count($state['cards'] ?? [])) ? $count.' '.Str::plural('card', $count) : null))
            ->icon('heroicon-o-square-3-stack-3d')
            ->schema([
                self::blockKey(),
                TextInput::make('heading')->maxLength(255)->columnSpanFull(),
                Repeater::make('cards')
                    ->hiddenLabel()
                    ->schema([
                        self::blockKey(),
                        TextInput::make('chip')->maxLength(40)->placeholder('Small label above the heading (optional)'),
                        TextInput::make('heading')->required()->maxLength(120),
                        Textarea::make('description')->rows(3)->maxLength(600)->columnSpanFull(),
                        Select::make('media_type')
                            ->options(['icon' => 'Icon', 'image' => 'Photo'])
                            ->default('icon')
                            ->live(),
                        Select::make('icon')
                            ->options([
                                'star' => 'Star', 'bolt' => 'Bolt', 'fire' => 'Fire', 'crown' => 'Crown',
                                'sparkles' => 'Sparkles', 'trophy' => 'Trophy', 'heart' => 'Heart',
                                'shield-check' => 'Shield check', 'map-pin' => 'Map pin', 'phone' => 'Phone',
                                'envelope' => 'Envelope', 'globe-alt' => 'Globe', 'truck' => 'Truck',
                                'wrench-screwdriver' => 'Wrench', 'user-group' => 'User group',
                            ])
                            ->default('star')
                            ->visible(fn (Get $get) => ($get('media_type') ?? 'icon') === 'icon'),
                        self::blockUpload('image')
                            ->visible(fn (Get $get) => $get('media_type') === 'image')
                            ->columnSpanFull(),
                        Select::make('media_position')
                            ->label('Media position')
                            ->options(['top' => 'Top', 'left' => 'Left', 'right' => 'Right', 'background' => 'Background'])
                            ->default('top'),
                        TextInput::make('cta_label')->maxLength(60)->placeholder('Learn more'),
                        self::link('cta_url', 'CTA URL'),
                    ])
                    ->columns(2)
                    ->reorderable()
                    ->collapsible()
                    ->itemLabel(fn (array $state) => $state['heading'] ?? null)
                    ->addActionLabel('Add card')
                    ->columnSpanFull(),
            ])
            ->preview('filament.pages.block-previews.cards');
    }

    public static function cta(): Block
    {
        return Block::make('cta')
            ->label(fn (?array $state) => self::itemLabel('Call to action', $state['heading'] ?? null))
            ->icon('heroicon-o-megaphone')
            ->schema([
                self::blockKey(),
                TextInput::make('eyebrow')->label('Eyebrow label')->maxLength(60),
                TextInput::make('heading')->required()->maxLength(120),
                Textarea::make('text')->rows(2)->maxLength(300)->columnSpanFull(),
                Select::make('layout')
                    ->options(['standard' => 'Standard — large centered panel', 'condensed' => 'Condensed — slim horizontal bar'])
                    ->default('standard'),
                Select::make('background')
                    ->options(['brand' => 'Brand', 'dark' => 'Dark', 'accent' => 'Accent', 'stone' => 'Stone tint'])
                    ->default('brand'),
                Select::make('icon')
                    ->options([
                        '' => 'None',
                        'megaphone' => 'Megaphone', 'bolt' => 'Bolt', 'sparkles' => 'Sparkles', 'star' => 'Star',
                        'phone' => 'Phone', 'envelope' => 'Envelope', 'map-pin' => 'Map pin', 'chat-bubble-left-right' => 'Chat',
                    ])
                    ->default('')
                    ->helperText('Condensed bars can lead with an icon.'),
                self::buttonsRepeater()->addActionLabel('Add button'),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.cta');
    }

    /**
     * Stable per-block id; the builder drops its own row keys on save, so
     * media rows are tied to this instead.
     */
    protected static function blockKey(): Hidden
    {
        return Hidden::make('key')->default(fn () => (string) Str::uuid())->dehydrated();
    }

    protected static function blockUpload(string $name): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($name)
            ->collection(Page::MEDIA_COLLECTION)
            // Filament defaults uploads to the app's (private) local disk;
            // block images must be publicly servable under /storage.
            ->disk('public')
            ->visibility('public')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->imageEditor()
            ->maxSize(8192)
            ->customProperties(fn (Get $get) => ['block' => $get('key')])
            ->filterMediaUsing(fn (Collection $media, Get $get) => $media->where(fn (Media $item) => $item->getCustomProperty('block') === $get('key')));
    }

    /** A link field that also accepts site-relative paths and #anchors. */
    protected static function link(string $name, string $label = 'URL'): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->maxLength(500)
            ->rules([self::LINK_RULE])
            ->placeholder('https://…, /pricing or #anchor');
    }

    protected static function buttonsRepeater(string $name = 'buttons'): Repeater
    {
        return Repeater::make($name)
            ->hiddenLabel()
            ->schema([
                TextInput::make('label')->required()->maxLength(60),
                self::link('url')->required(),
                Select::make('style')->options(['solid' => 'Solid', 'outline' => 'Outline', 'ghost' => 'Ghost', 'chip' => 'Chip'])->default('solid'),
            ])
            ->columns(3)
            ->reorderable()
            ->columnSpanFull();
    }

    public static function testimonials(): Block
    {
        return Block::make('testimonials')
            ->label(fn (?array $state) => self::itemLabel('Testimonials', $state['heading'] ?? null))
            ->icon('heroicon-o-star')
            ->schema([
                self::blockKey(),
                TextInput::make('heading')->maxLength(255),
                Repeater::make('quotes')
                    ->hiddenLabel()
                    ->schema([
                        Textarea::make('quote')->rows(3)->required()->maxLength(600)->columnSpanFull(),
                        TextInput::make('name')->required()->maxLength(120),
                        TextInput::make('role')->maxLength(120),
                    ])
                    ->columns(2)
                    ->reorderable()
                    ->collapsible()
                    ->itemLabel(fn (array $state) => $state['name'] ?? null)
                    ->addActionLabel('Add quote')
                    ->columnSpanFull(),
            ])
            ->preview('filament.pages.block-previews.testimonials');
    }

    /** Big typed numbers: members, years running, events a year. */
    public static function stats(): Block
    {
        return Block::make('stats')
            ->label(fn (?array $state) => self::itemLabel('Stats', $state['heading'] ?? collect($state['items'] ?? [])->pluck('label')->filter()->implode(' · ')))
            ->icon('heroicon-o-chart-bar')
            ->schema([
                self::blockKey(),
                TextInput::make('heading')->maxLength(255),
                Select::make('style')
                    ->options(['tiles' => 'Tiles — big numbers', 'pills' => 'Pills — compact centered row'])
                    ->default('tiles'),
                Repeater::make('items')
                    ->hiddenLabel()
                    ->schema([
                        TextInput::make('label')->required()->maxLength(60),
                        TextInput::make('value')->required()->maxLength(20),
                        TextInput::make('suffix')->maxLength(8)->placeholder('+'),
                    ])
                    ->columns(3)
                    ->reorderable()
                    ->addActionLabel('Add stat')
                    ->columnSpanFull(),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.stats');
    }

    /** The live membership plan ladder, so a join page never goes stale. */
    public static function plans(): Block
    {
        return Block::make('plans')
            ->label(fn (?array $state) => self::itemLabel('Membership plans', $state['heading'] ?? null))
            ->icon('heroicon-o-credit-card')
            ->schema([
                self::blockKey(),
                TextInput::make('eyebrow')->label('Eyebrow')->maxLength(60),
                TextInput::make('heading')->maxLength(120)->default('Become a member'),
                Textarea::make('subheading')->maxLength(255)->columnSpanFull(),
                TextInput::make('cta_label')->label('Button label')->maxLength(40)->default('Join'),
                self::link('cta_url', 'Button URL')->helperText('Defaults to the sign-up page.'),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.plans');
    }

    public static function pages(): Block
    {
        return Block::make('pages')
            ->label(fn (?array $state) => self::itemLabel('Pages', $state['heading'] ?? null))
            ->icon('heroicon-o-newspaper')
            ->schema([
                self::blockKey(),
                TextInput::make('heading')->maxLength(255),
                Select::make('source')
                    ->options(['picked' => 'Hand-picked pages', 'filter' => 'Latest pages'])
                    ->default('filter')
                    ->required()
                    ->live(),
                Select::make('pages')
                    ->label('Pages')
                    ->multiple()
                    ->searchable()
                    ->getSearchResultsUsing(fn (string $search, ?Page $record) => Page::query()->whereKeyNot($record?->getKey())->whereLike('title', "%{$search}%")->orderBy('title')->limit(30)->pluck('title', 'id'))
                    ->getOptionLabelsUsing(fn (array $values) => Page::query()->whereKey($values)->pluck('title', 'id'))
                    ->visible(fn (Get $get) => $get('source') === 'picked')
                    ->helperText('Shown in the order selected; drafts are skipped.')
                    ->columnSpanFull(),
                Select::make('sort')
                    ->options(['newest' => 'Newest', 'oldest' => 'Oldest', 'title' => 'A–Z'])
                    ->default('newest')
                    ->visible(fn (Get $get) => $get('source') === 'filter'),
                TextInput::make('limit')->numeric()->minValue(1)->maxValue(50)->default(6)
                    ->visible(fn (Get $get) => $get('source') === 'filter'),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.pages');
    }

    /** Banner with an optional background image and buttons; carries the h1 when it opens the page. */
    public static function hero(): Block
    {
        return Block::make('hero')
            ->label(fn (?array $state) => self::itemLabel('Hero', $state['title'] ?? null))
            ->icon('heroicon-o-bolt')
            ->schema([
                self::blockKey(),
                TextInput::make('eyebrow')->label('Eyebrow label')->maxLength(60),
                TextInput::make('title')->required()->maxLength(120),
                Textarea::make('subtitle')->rows(2)->maxLength(255)->columnSpanFull(),
                self::blockUpload('image')->label('Background image')->columnSpanFull(),
                Select::make('align')->options(['center' => 'Centred', 'left' => 'Left'])->default('center'),
                self::buttonsRepeater()->addActionLabel('Add button'),
            ])
            ->columns(2)
            ->preview('filament.pages.block-previews.hero');
    }
}
