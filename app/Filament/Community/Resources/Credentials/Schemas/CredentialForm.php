<?php

namespace App\Filament\Community\Resources\Credentials\Schemas;

use App\Enums\CredentialType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CredentialForm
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
                Select::make('type')
                    ->options(CredentialType::class)
                    ->required(),
                DatePicker::make('completed_at')
                    ->default(today())
                    ->required(),
                DatePicker::make('expires_at'),
                Hidden::make('verified_by')
                    ->default(fn (): ?int => auth()->id()),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
