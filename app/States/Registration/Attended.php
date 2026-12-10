<?php

namespace App\States\Registration;

class Attended extends RegistrationState
{
    public static $name = 'attended';

    public function label(): string
    {
        return 'Attended';
    }

    public function holdsSeat(): bool
    {
        return true;
    }
}
