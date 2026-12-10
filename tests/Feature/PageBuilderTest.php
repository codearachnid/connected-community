<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Community\Resources\Pages\Pages\CreatePage;
use App\Filament\Community\Resources\Pages\Pages\EditPage;
use App\Filament\Community\Resources\Pages\Support\Blocks;
use App\Models\MembershipPlan;
use App\Models\Page;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

/** Ported from Sawmill's page builder suite, minus the directory blocks. */
class PageBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('community'));
        Storage::fake('public');

        RoleModel::findOrCreate(Role::CommunityManager->value);
        $this->admin = User::factory()->create()->assignRole(Role::CommunityManager);
    }

    public function test_image_block_upload_is_tied_to_its_block_key(): void
    {
        Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->fillForm([
                'title' => 'About Us',
                'slug' => 'about-us',
                'status' => 'published',
                'published_at' => now(),
                'blocks' => [
                    ['type' => 'text', 'data' => ['key' => 'blk-text', 'content' => '<p>Hello</p>']],
                    ['type' => 'image', 'data' => ['key' => 'blk-img', 'image' => [UploadedFile::fake()->image('hero.jpg', 640, 480)], 'alt' => 'Hero']],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $page = Page::query()->firstWhere('slug', 'about-us');

        $this->assertNotNull($page);
        $this->assertCount(1, $page->blockMedia('blk-img'));
        $this->assertCount(0, $page->blockMedia('blk-text'));
        $this->assertSame('blk-img', $page->getFirstMedia(Page::MEDIA_COLLECTION)->getCustomProperty('block'));

        $this->get('/about-us')->assertOk()->assertSee('Hello')->assertSee('alt="Hero"', false);
    }

    public function test_removing_a_block_deletes_its_media(): void
    {
        $page = Page::factory()->create([
            'blocks' => [['type' => 'image', 'data' => ['key' => 'blk-img', 'alt' => '']]],
        ]);
        $page->addMedia(UploadedFile::fake()->image('a.jpg'))
            ->withCustomProperties(['block' => 'blk-img'])
            ->toMediaCollection(Page::MEDIA_COLLECTION);

        $this->assertCount(1, $page->fresh()->blockMedia('blk-img'));

        Livewire::actingAs($this->admin)
            ->test(EditPage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['blocks' => [['type' => 'text', 'data' => ['key' => 'blk-text', 'content' => '<p>Replaced</p>']]]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertCount(0, $page->fresh()->getMedia(Page::MEDIA_COLLECTION));
    }

    public function test_reserved_slug_is_rejected(): void
    {
        Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->fillForm(['title' => 'Events', 'slug' => 'events', 'status' => 'draft'])
            ->call('create')
            ->assertHasFormErrors(['slug']);
    }

    public function test_pages_block_lists_picked_pages_in_order_or_filtered_pages(): void
    {
        $first = Page::factory()->create(['title' => 'Older Post', 'published_at' => now()->subDays(2)]);
        $second = Page::factory()->create(['title' => 'Newer Post', 'published_at' => now()->subDay()]);
        $draft = Page::factory()->create(['title' => 'Draft Post', 'status' => 'draft']);

        $picked = Page::factory()->create([
            'slug' => 'picked', 'published_at' => now()->subWeek(),
            'blocks' => [['type' => 'pages', 'data' => ['key' => 'blk', 'source' => 'picked', 'pages' => [$second->id, $first->id, $draft->id]]]],
        ]);
        $filtered = Page::factory()->create([
            'slug' => 'filtered', 'published_at' => now()->subWeek(),
            'blocks' => [['type' => 'pages', 'data' => ['key' => 'blk', 'source' => 'filter', 'sort' => 'newest', 'limit' => 1]]],
        ]);

        $this->assertSame(['Newer Post', 'Older Post'], $picked->blockPages($picked->blocks[0]['data'])->pluck('title')->all());
        $pickedBody = Str::before($this->get('/picked')->assertOk()->getContent(), '<footer');
        $this->assertStringContainsString('Newer Post', $pickedBody);
        $this->assertStringContainsString('Older Post', $pickedBody);
        $this->assertStringNotContainsString('Draft Post', $pickedBody);

        $filteredBody = Str::before($this->get('/filtered')->assertOk()->getContent(), '<footer');
        $this->assertStringContainsString('Newer Post', $filteredBody);
        $this->assertStringNotContainsString('Older Post', $filteredBody);
    }

    public function test_section_block_renders_columns_with_width_spans(): void
    {
        Page::factory()->create([
            'slug' => 'sections',
            'blocks' => [
                [
                    'type' => 'section',
                    'data' => [
                        'key' => 'sec',
                        'background' => 'brand',
                        'padding' => 'normal',
                        'anchor' => 'intro',
                        'columns' => [
                            ['type' => 'column', 'data' => ['key' => 'col-a', 'width' => 'third', 'blocks' => [['type' => 'text', 'data' => ['key' => 'col-a-t', 'content' => '<p>Left column</p>']]]]],
                            ['type' => 'column', 'data' => ['key' => 'col-b', 'width' => 'two-thirds', 'blocks' => [['type' => 'heading', 'data' => ['key' => 'col-b-h', 'text' => 'Right column', 'level' => 'h2']]]]],
                        ],
                    ],
                ],
            ],
        ]);

        $this->get('/sections')->assertOk()
            ->assertSee('id="intro"', false)
            ->assertSee('md:col-span-4', false)
            ->assertSee('md:col-span-8', false)
            ->assertSee('Left column')
            ->assertSee('Right column');
    }

    public function test_video_block_embeds_youtube_and_rejects_other_urls(): void
    {
        Page::factory()->create([
            'slug' => 'video',
            'blocks' => [['type' => 'video', 'data' => ['key' => 'vid', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']]],
        ]);

        $this->get('/video')->assertOk()
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('aspect-video', false);

        Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->fillForm([
                'title' => 'Bad video',
                'slug' => 'bad-video',
                'status' => 'draft',
                'blocks' => [['type' => 'video', 'data' => ['key' => 'vid', 'url' => 'https://example.com/watch.mp4']]],
            ])
            ->call('create')
            ->assertHasFormErrors(['blocks.0.data.url']);
    }

    public function test_interactive_blocks_render_their_markup(): void
    {
        Page::factory()->create([
            'slug' => 'interactive',
            'blocks' => [
                ['type' => 'accordion', 'data' => ['key' => 'acc', 'items' => [['question' => 'Is there parking?', 'answer' => '<p>Yes, plenty.</p>']]]],
                ['type' => 'tabs', 'data' => ['key' => 'tab', 'tabs' => [['label' => 'Hours', 'content' => '<p>9 to 5</p>']]]],
                ['type' => 'show_more', 'data' => ['key' => 'more', 'content' => '<p>Long story</p>', 'label' => 'Read on', 'clamp' => 'short']],
                ['type' => 'modal', 'data' => ['key' => 'mod', 'trigger' => 'Open details', 'title' => 'Details', 'content' => '<p>Hidden body</p>']],
                ['type' => 'buttons', 'data' => ['key' => 'btn', 'buttons' => [['label' => 'Book now', 'url' => 'https://example.com', 'style' => 'solid']]]],
                ['type' => 'quote', 'data' => ['key' => 'q', 'quote' => 'Best bakery in town', 'cite_name' => 'Ada', 'cite_role' => 'Regular']],
                ['type' => 'callout', 'data' => ['key' => 'co', 'tone' => 'warning', 'title' => 'Heads up', 'content' => '<p>Closed Sundays</p>']],
                ['type' => 'divider', 'data' => ['key' => 'd', 'style' => 'dots']],
                ['type' => 'spacer', 'data' => ['key' => 'sp', 'height' => 'lg']],
            ],
        ]);

        $this->get('/interactive')->assertOk()
            ->assertSee('Is there parking?')
            ->assertSee('Hours')
            ->assertSee('Read on')
            ->assertSee('Open details')
            ->assertSee('Hidden body')
            ->assertSee('Book now')
            ->assertSee('Best bakery in town')
            ->assertSee('Closed Sundays')
            ->assertSee('aria-hidden', false);
    }

    public function test_lottie_player_script_loads_only_when_a_lottie_block_exists(): void
    {
        Page::factory()->create([
            'slug' => 'with-lottie',
            'blocks' => [['type' => 'lottie', 'data' => ['key' => 'lo', 'url' => 'https://example.com/anim.json', 'max_width' => 300]]],
        ]);
        Page::factory()->create([
            'slug' => 'without-lottie',
            'blocks' => [['type' => 'text', 'data' => ['key' => 't', 'content' => '<p>Plain</p>']]],
        ]);

        $this->get('/with-lottie')->assertOk()->assertSee('lottie-player', false);
        $this->get('/without-lottie')->assertOk()->assertDontSee('lottie-player', false);
    }

    public function test_removing_a_nested_column_block_deletes_its_media(): void
    {
        $page = Page::factory()->create([
            'blocks' => [
                [
                    'type' => 'section',
                    'data' => [
                        'key' => 'sec',
                        'columns' => [
                            ['type' => 'column', 'data' => ['key' => 'col', 'width' => 'half', 'blocks' => [['type' => 'image', 'data' => ['key' => 'nested-img', 'alt' => '']]]]],
                        ],
                    ],
                ],
            ],
        ]);
        $page->addMedia(UploadedFile::fake()->image('n.jpg'))
            ->withCustomProperties(['block' => 'nested-img'])
            ->toMediaCollection(Page::MEDIA_COLLECTION);

        $this->assertCount(1, $page->fresh()->blockMedia('nested-img'));

        Livewire::actingAs($this->admin)
            ->test(EditPage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['blocks' => [['type' => 'text', 'data' => ['key' => 'blk-text', 'content' => '<p>Replaced</p>']]]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertCount(0, $page->fresh()->getMedia(Page::MEDIA_COLLECTION));
    }

    public function test_collapsed_block_labels_show_a_content_snippet(): void
    {
        $this->assertSame('Heading', Blocks::itemLabel('Heading', null));
        $this->assertSame('Heading: Welcome home', Blocks::itemLabel('Heading', "  Welcome \n home "));
        $this->assertSame('Text: '.str_repeat('a', 60).'...', Blocks::itemLabel('Text', str_repeat('a', 80)));
    }

    public function test_rekey_regenerates_nested_keys_and_copies_media_to_the_new_key(): void
    {
        $page = Page::factory()->create([
            'blocks' => [['type' => 'image', 'data' => ['key' => 'blk-img', 'alt' => 'A']]],
        ]);
        $page->addMedia(UploadedFile::fake()->image('a.jpg'))
            ->withCustomProperties(['block' => 'blk-img'])
            ->toMediaCollection(Page::MEDIA_COLLECTION);
        $original = $page->getFirstMedia(Page::MEDIA_COLLECTION);

        $clone = Blocks::rekey(['type' => 'image', 'data' => ['key' => 'blk-img', 'alt' => 'A', 'image' => [$original->uuid => $original->uuid]]], $page, $page);

        $this->assertNotSame('blk-img', $clone['data']['key']);
        $this->assertCount(1, $page->fresh()->blockMedia('blk-img'));
        $copies = $page->fresh()->blockMedia($clone['data']['key']);
        $this->assertCount(1, $copies);
        $this->assertSame([$copies->first()->uuid => $copies->first()->uuid], $clone['data']['image']);

        // Section columns and gallery rows are rekeyed too; with no source, uploads are emptied.
        $section = Blocks::rekey(['type' => 'section', 'data' => ['key' => 's', 'columns' => ['u1' => ['type' => 'column', 'data' => [
            'key' => 'c',
            'blocks' => [['type' => 'gallery', 'data' => ['key' => 'g', 'items' => [['key' => 'row', 'image' => ['x' => 'x'], 'alt' => 'r']]]]],
        ]]]]]);
        $column = $section['data']['columns']['u1']['data'];

        $this->assertNotSame('s', $section['data']['key']);
        $this->assertNotSame('c', $column['key']);
        $this->assertNotSame('row', $column['blocks'][0]['data']['items'][0]['key']);
        $this->assertSame([], $column['blocks'][0]['data']['items'][0]['image']);
    }

    public function test_duplicate_action_creates_a_draft_copy_with_its_own_media(): void
    {
        $page = Page::factory()->create([
            'slug' => 'about',
            'title' => 'About',
            'blocks' => [['type' => 'image', 'data' => ['key' => 'img', 'alt' => 'A']]],
        ]);
        $page->addMedia(UploadedFile::fake()->image('a.jpg'))
            ->withCustomProperties(['block' => 'img'])
            ->toMediaCollection(Page::MEDIA_COLLECTION);

        Livewire::actingAs($this->admin)
            ->test(EditPage::class, ['record' => $page->getRouteKey()])
            ->callAction('replicate')
            ->assertHasNoErrors();

        $copy = Page::query()->firstWhere('slug', 'copy-of-about');

        $this->assertNotNull($copy);
        $this->assertSame('draft', $copy->status);
        $this->assertNotSame('img', $copy->blocks[0]['data']['key']);
        $this->assertCount(1, $copy->blockMedia($copy->blocks[0]['data']['key']));
        $this->assertCount(1, $page->fresh()->blockMedia('img'));
    }

    public function test_editors_can_preview_drafts_that_stay_hidden_from_visitors(): void
    {
        Page::factory()->draft()->create(['slug' => 'coming-soon']);

        $this->get('/coming-soon')->assertNotFound();
        $this->actingAs($this->admin)->get('/coming-soon')->assertOk()->assertSee('Draft preview')->assertSee('noindex', false);
    }

    public function test_buttons_accept_site_relative_links_and_reject_other_schemes(): void
    {
        $submit = fn (string $url) => Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->fillForm([
                'title' => 'Links',
                'slug' => 'links-'.Str::lower(Str::random(6)),
                'status' => 'draft',
                'blocks' => [['type' => 'buttons', 'data' => ['key' => 'b', 'buttons' => [['label' => 'Go', 'url' => $url, 'style' => 'solid']]]]],
            ])
            ->call('create');

        $submit('/pricing')->assertHasNoFormErrors();
        $submit('#faq')->assertHasNoFormErrors();
        $submit('https://example.com/x')->assertHasNoFormErrors();
        $submit('javascript:alert(1)')->assertHasFormErrors(['blocks.0.data.buttons.0.url']);
    }

    public function test_cta_block_condensed_layout_renders_a_slim_bar(): void
    {
        Page::factory()->create([
            'slug' => 'slim-cta',
            'blocks' => [[
                'type' => 'cta',
                'data' => ['key' => 'cta', 'layout' => 'condensed', 'icon' => 'megaphone', 'heading' => 'Own a sawmill?', 'text' => 'Add your listing in minutes.', 'buttons' => [['label' => 'Claim it', 'url' => '/register', 'style' => 'solid']]],
            ]],
        ]);
        Page::factory()->create([
            'slug' => 'big-cta',
            'blocks' => [['type' => 'cta', 'data' => ['key' => 'cta', 'heading' => 'Own a sawmill?']]],
        ]);

        $this->get('/slim-cta')->assertOk()
            ->assertSee('Own a sawmill?')
            ->assertSee('<svg', false)         // the heroicon rendered
            ->assertSee('sm:flex-row')      // horizontal bar
            ->assertSee('py-4')             // slim padding, not the py-12 hero panel
            ->assertDontSee('py-12');

        // Standard layout is untouched.
        $this->get('/big-cta')->assertOk()->assertSee('py-12')->assertDontSee('sm:flex-row');
    }

    public function test_cards_block_renders_chip_icon_and_cta_in_every_alignment(): void
    {
        Page::factory()->create([
            'slug' => 'cards',
            'blocks' => [[
                'type' => 'cards',
                'data' => ['key' => 'c', 'heading' => 'Why us', 'cards' => [
                    ['key' => 'c1', 'chip' => 'Fast', 'heading' => 'Quick turnaround', 'description' => 'Most orders cut within a week.', 'media_type' => 'icon', 'icon' => 'bolt', 'media_position' => 'left', 'cta_label' => 'See how', 'cta_url' => '/about'],
                    ['key' => 'c2', 'heading' => 'No frills card', 'media_type' => 'icon', 'icon' => 'star', 'media_position' => 'background'],
                ]],
            ]],
        ]);

        $this->get('/cards')->assertOk()
            ->assertSee('Why us')
            ->assertSee('Quick turnaround')
            ->assertSee('Most orders cut within a week.')
            ->assertSee('href="/about"', false)
            ->assertSee('See how')
            ->assertSee('flex-row')          // left alignment
            ->assertSee('No frills card');   // background without photo degrades to top, still visible
    }

    public function test_grid_blocks_and_multi_column_sections_widen_the_page(): void
    {
        Page::factory()->create(['slug' => 'narrow', 'blocks' => [['type' => 'text', 'data' => ['key' => 't', 'content' => '<p>Hi</p>']]]]);
        Page::factory()->create(['slug' => 'wide', 'blocks' => [['type' => 'plans', 'data' => ['key' => 'p']]]]);

        $this->get('/narrow')->assertOk()->assertSee('max-w-3xl', false);
        $this->get('/wide')->assertOk()->assertSee('max-w-6xl', false);
    }

    public function test_gallery_rows_render_their_own_alt_text_and_captions(): void
    {
        $page = Page::factory()->create([
            'slug' => 'gallery',
            'blocks' => [['type' => 'gallery', 'data' => ['key' => 'g', 'items' => [
                ['key' => 'row-1', 'alt' => 'Front door', 'caption' => 'The entrance'],
                ['key' => 'row-2', 'alt' => 'Back patio'],
            ]]]],
        ]);
        foreach (['row-1', 'row-2'] as $key) {
            $page->addMedia(UploadedFile::fake()->image($key.'.jpg'))->withCustomProperties(['block' => $key])->toMediaCollection(Page::MEDIA_COLLECTION);
        }

        $this->get('/gallery')->assertOk()
            ->assertSee('alt="Front door"', false)
            ->assertSee('alt="Back patio"', false)
            ->assertSee('The entrance');
    }

    public function test_image_block_serves_responsive_sources_with_dimensions(): void
    {
        $page = Page::factory()->create([
            'slug' => 'photo',
            'blocks' => [['type' => 'image', 'data' => ['key' => 'img', 'alt' => 'Shop front', 'size' => 'medium', 'link' => '/pricing']]],
        ]);
        $page->addMedia(UploadedFile::fake()->image('shop.jpg', 1200, 800))->withCustomProperties(['block' => 'img'])->toMediaCollection(Page::MEDIA_COLLECTION);

        $this->get('/photo')->assertOk()
            ->assertSee('srcset="', false)
            ->assertSee('width="', false)
            ->assertSee('md:w-2/3', false)
            ->assertSee('href="/pricing"', false);
    }

    public function test_seo_overrides_and_summary_fallback_apply_to_the_head(): void
    {
        $blocks = [['type' => 'text', 'data' => ['key' => 't', 'content' => '<p>Derived summary text.</p>']]];
        Page::factory()->create([
            'slug' => 'about',
            'title' => 'About',
            'excerpt' => null,
            'meta_title' => 'About our directory',
            'meta_description' => 'Custom description',
            'noindex' => true,
            'blocks' => $blocks,
        ]);
        Page::factory()->create(['slug' => 'plain', 'title' => 'Plain', 'excerpt' => null, 'blocks' => $blocks]);

        $this->get('/about')->assertOk()
            ->assertSee('<title>About our directory · ', false)
            ->assertSee('name="description" content="Custom description"', false)
            ->assertSee('name="robots"', false);
        $this->get('/plain')->assertOk()
            ->assertSee('name="description" content="Derived summary text."', false)
            ->assertDontSee('name="robots"', false);
    }

    public function test_testimonials_block_renders_custom_quotes(): void
    {
        Page::factory()->create([
            'slug' => 'voices',
            'blocks' => [['type' => 'testimonials', 'data' => ['key' => 't', 'quotes' => [['quote' => 'Lovely spot', 'name' => 'Grace', 'role' => 'Member']]]]],
        ]);

        $this->get('/voices')->assertOk()->assertSee('Lovely spot')->assertSee('Grace')->assertSee('Member');
    }

    public function test_plans_block_lists_active_membership_plans_and_links_to_sign_up(): void
    {
        MembershipPlan::factory()->create(['name' => 'Shop', 'price_cents' => 12000, 'shop_visits_per_year' => null, 'is_active' => true]);
        MembershipPlan::factory()->create(['name' => 'Retired', 'is_active' => false]);
        Page::factory()->create(['slug' => 'join', 'blocks' => [['type' => 'plans', 'data' => ['key' => 'p', 'heading' => 'Become a member']]]]);

        $this->get('/join')->assertOk()
            ->assertSee('$120')
            ->assertSee('Unlimited shop visits')
            ->assertDontSee('Retired')
            ->assertSee('href="'.route('filament.member.auth.register').'"', false);
    }

    public function test_page_route_never_shadows_real_routes(): void
    {
        $this->get('/events')->assertOk();
        $this->assertContains('events', Page::reservedSlugs());
        $this->assertSame('events-2', Page::uniqueSlug('events'));
        $this->get('/no-such-page')->assertNotFound();
    }
}
