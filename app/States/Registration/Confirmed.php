<?php

namespace App\States\Registration;

class Confirmed extends RegistrationState
{
    public static $name = 'confirmed';

    public function label(): string
    {
        return 'Confirmed';
    }

    public function holdsSeat(): bool
    {
        return true;
    }
}
