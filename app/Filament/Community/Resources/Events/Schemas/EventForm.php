<?php

namespace App\Filament\Community\Resources\Events\Schemas;

use App\Enums\EventCategory;
use App\Filament\Forms\MoneyInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Details')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->columnSpanFull(),
                        Select::make('category')
                            ->options(EventCategory::class)
                            ->required(),
                        Select::make('location_id')
                            ->relationship('location', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')->required(),
                                TextInput::make('address'),
                            ]),
                        DateTimePicker::make('starts_at')
                            ->required()
                            ->seconds(false),
                        DateTimePicker::make('ends_at')
                            ->seconds(false)
                            ->after('starts_at'),
                        Textarea::make('summary')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('body')
                            ->columnSpanFull(),
                        SpatieMediaLibraryFileUpload::make('cover')
                            ->collection('cover')
                            ->image()
                            ->columnSpanFull(),
                    ]),
                Section::make('Registration')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('registration_open')
                            ->default(true)
                            ->helperText('Off for drop-in events like monthly meetings.'),
                        TextInput::make('capacity')
                            ->numeric()
                            ->minValue(1)
                            ->helperText('Leave empty for unlimited. Full events take a waitlist.'),
                        MoneyInput::make('price_cents')
                            ->label('Price')
                            ->default(0)
                            ->required(),
                        Toggle::make('members_only'),
                        Toggle::make('requires_safety_class'),
                        TextInput::make('stream_url')
                            ->label('Live stream URL')
                            ->url(),
                        DateTimePicker::make('published_at')
                            ->seconds(false)
                            ->helperText('Hidden from the public site until this time. Empty = draft.'),
                        TextInput::make('slug')
                            ->helperText('Generated from the title and date when left empty.')
                            ->unique(ignoreRecord: true),
                    ]),
            ]);
    }
}
