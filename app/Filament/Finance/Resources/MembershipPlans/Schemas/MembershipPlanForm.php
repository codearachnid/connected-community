<?php

namespace App\Filament\Finance\Resources\MembershipPlans\Schemas;

use App\Filament\Forms\MoneyInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MembershipPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Textarea::make('description')
                    ->columnSpanFull(),
                MoneyInput::make('price_cents')
                    ->label('Annual price')
                    ->required(),
                TextInput::make('shop_visits_per_year')
                    ->numeric()
                    ->minValue(0)
                    ->helperText('Leave empty for unlimited shop access.'),
                TextInput::make('stripe_price_id'),
                Toggle::make('is_active')
                    ->default(true),
                TextInput::make('position')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
