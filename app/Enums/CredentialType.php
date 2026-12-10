<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Credentials a member must hold before shop use or certain events.
 */
enum CredentialType: string implements HasLabel
{
    case SafetyClass = 'safety_class';
    case Waiver = 'waiver';
    case GuardianWaiver = 'guardian_waiver';

    public function getLabel(): string
    {
        return match ($this) {
            self::SafetyClass => 'Safety class',
            self::Waiver => 'Liability waiver',
            self::GuardianWaiver => 'Guardian waiver (minors)',
        };
    }
}
