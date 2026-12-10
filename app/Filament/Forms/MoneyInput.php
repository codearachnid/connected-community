<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\TextInput;

/**
 * Money is stored as integer cents and edited as dollars.
 */
final class MoneyInput
{
    public static function make(string $name): TextInput
    {
        return TextInput::make($name)
            ->numeric()
            ->prefix('$')
            ->minValue(0)
            ->step(0.01)
            ->formatStateUsing(fn (?int $state): ?string => $state === null ? null : number_format($state / 100, 2, '.', ''))
            ->dehydrateStateUsing(fn (mixed $state): ?int => blank($state) ? null : (int) round(((float) $state) * 100));
    }
}
