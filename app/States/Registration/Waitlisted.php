<?php

namespace App\States\Registration;

class Waitlisted extends RegistrationState
{
    public static $name = 'waitlisted';

    public function label(): string
    {
        return 'Waitlisted';
    }
}
