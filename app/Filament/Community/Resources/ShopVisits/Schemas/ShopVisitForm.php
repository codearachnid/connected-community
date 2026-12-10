<?php

namespace App\Filament\Community\Resources\ShopVisits\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ShopVisitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('visited_at')
                    ->default(now())
                    ->seconds(false)
                    ->required(),
                Hidden::make('recorded_by')
                    ->default(fn (): ?int => auth()->id()),
            ]);
    }
}
