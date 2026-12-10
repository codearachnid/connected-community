<?php

namespace App\States\Registration;

class Cancelled extends RegistrationState
{
    public static $name = 'cancelled';

    public function label(): string
    {
        return 'Cancelled';
    }
}
