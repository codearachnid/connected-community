<?php

namespace App\States\Registration;

use App\Models\Registration;
use Spatie\ModelStates\State;
use Spatie\ModelStates\StateConfig;

/**
 * @extends State<Registration>
 */
abstract class RegistrationState extends State
{
    abstract public function label(): string;

    /**
     * Whether this registration holds one of the event's seats.
     */
    public function holdsSeat(): bool
    {
        return false;
    }

    public static function config(): StateConfig
    {
        return parent::config()
            ->default(Confirmed::class)
            ->allowTransition(Waitlisted::class, Confirmed::class)
            ->allowTransition([Confirmed::class, Waitlisted::class], Cancelled::class)
            ->allowTransition(Cancelled::class, Confirmed::class)
            ->allowTransition(Cancelled::class, Waitlisted::class)
            ->allowTransition(Confirmed::class, Attended::class);
    }
}
