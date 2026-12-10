<?php

namespace App\Filament\Finance\Resources\Memberships\Schemas;

use App\Enums\PaymentMethod;
use App\Filament\Forms\MoneyInput;
use App\Models\MembershipPlan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MembershipForm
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
                Select::make('membership_plan_id')
                    ->label('Plan')
                    ->relationship('plan', 'name')
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('amount_cents', $state ? number_format(MembershipPlan::find($state)?->price_cents / 100, 2, '.', '') : null)),
                DatePicker::make('starts_at')
                    ->default(today())
                    ->required(),
                DatePicker::make('expires_at')
                    ->default(today()->addYear()->subDay())
                    ->after('starts_at')
                    ->required(),
                DateTimePicker::make('cancelled_at'),
                MoneyInput::make('amount_cents')
                    ->label('Amount paid')
                    ->required(),
                Select::make('payment_method')
                    ->options(PaymentMethod::class)
                    ->required(),
                TextInput::make('reference'),
                Hidden::make('recorded_by')
                    ->default(fn (): ?int => auth()->id()),
            ]);
    }
}
