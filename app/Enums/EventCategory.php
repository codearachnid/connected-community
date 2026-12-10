<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EventCategory: string implements HasLabel
{
    case Meeting = 'meeting';
    case Course = 'class';
    case OpenShop = 'open_shop';
    case Social = 'social';
    case Service = 'service';
    case Board = 'board';

    public function getLabel(): string
    {
        return match ($this) {
            self::Meeting => 'Meeting',
            self::Course => 'Class',
            self::OpenShop => 'Open shop',
            self::Social => 'Social',
            self::Service => 'Community service',
            self::Board => 'Board meeting',
        };
    }
}
