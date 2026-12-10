<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case Stripe = 'stripe';
    case Card = 'card';
    case Cash = 'cash';
    case Check = 'check';
    case Comp = 'comp';

    public function getLabel(): string
    {
        return match ($this) {
            self::Stripe => 'Card (online)',
            self::Card => 'Card (in person)',
            self::Cash => 'Cash',
            self::Check => 'Check',
            self::Comp => 'Complimentary',
        };
    }
}
