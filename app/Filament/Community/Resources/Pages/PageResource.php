<?php

namespace App\Filament\Community\Resources\Pages;

use App\Filament\Community\Resources\Pages\Pages\CreatePage;
use App\Filament\Community\Resources\Pages\Pages\EditPage;
use App\Filament\Community\Resources\Pages\Pages\ListPages;
use App\Filament\Community\Resources\Pages\Support\Blocks;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Communication';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Page')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->columns(2)
                        ->schema([
                            TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set, ?Page $record) => filled($record?->slug) ? null : $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->required()
                                ->maxLength(255)
                                ->alphaDash()
                                ->unique(ignoreRecord: true)
                                ->rules([fn () => Rule::notIn(Page::reservedSlugs())])
                                ->live(onBlur: true)
                                ->helperText(fn (Get $get): string => 'Served at '.rtrim(config('app.url'), '/').'/'.($get('slug') ?: '…')),
                            Textarea::make('excerpt')
                                ->rows(2)
                                ->helperText('The meta description and page-card summary unless the SEO description overrides it.')
                                ->columnSpanFull(),
                        ]),
                    Section::make('Content')
                        ->icon(Heroicon::OutlinedSquaresPlus)
                        ->description('Add blocks and drag to reorder. Collapsed blocks show a preview; click one to edit.')
                        ->schema([
                            Blocks::builder('blocks', Blocks::all(), previews: true)->hiddenLabel(),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Publishing')
                        ->icon(Heroicon::OutlinedPaperAirplane)
                        ->schema([
                            Select::make('status')
                                ->options(['draft' => 'Draft', 'published' => 'Published'])
                                ->default('draft')
                                ->required()
                                ->live(),
                            DateTimePicker::make('published_at')
                                ->default(now())
                                ->helperText('Future dates schedule the page.')
                                ->visible(fn (Get $get) => $get('status') === 'published'),
                        ]),
                    Section::make('SEO')
                        ->icon(Heroicon::OutlinedMagnifyingGlass)
                        ->description('Empty fields fall back to the title and excerpt.')
                        ->collapsible()
                        ->schema([
                            TextInput::make('meta_title')->label('Meta title')->maxLength(70),
                            Textarea::make('meta_description')->label('Meta description')->rows(3)->maxLength(320),
                            Toggle::make('noindex')->label('Hide from search engines'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('slug')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
                TextColumn::make('author.name')->toggleable(),
                TextColumn::make('published_at')->dateTime()->sortable(),
                TextColumn::make('updated_at')->since()->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published']),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('view')
                    ->label(fn (Page $record) => $record->isPublished() ? 'View' : 'Preview')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Page $record) => $record->url())
                    ->openUrlInNewTab(),
                static::duplicateAction(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }

    /** Copy a page as a draft: fresh slug, fresh block keys, its own media. */
    public static function duplicateAction(): ReplicateAction
    {
        return ReplicateAction::make()
            ->label('Duplicate')
            ->icon(Heroicon::OutlinedDocumentDuplicate)
            ->excludeAttributes(['slug', 'status', 'published_at'])
            ->beforeReplicaSaved(function (Page $replica): void {
                $replica->title = 'Copy of '.$replica->title;
                $replica->slug = Page::uniqueSlug(Str::slug($replica->title));
                $replica->status = 'draft';
                $replica->published_at = null;
                $replica->user_id = auth()->id();
            })
            ->afterReplicaSaved(fn (Page $replica, Page $record) => $replica->update([
                'blocks' => Blocks::rekey($record->blocks ?? [], $record, $replica),
            ]))
            ->successRedirectUrl(fn (Page $replica): string => static::getUrl('edit', ['record' => $replica]));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
