<?php

namespace App\Models;

use App\States\Registration\Cancelled;
use App\States\Registration\RegistrationState;
use Database\Factories\RegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Spatie\ModelStates\HasStates;

#[Fillable(['event_id', 'user_id', 'state', 'paid_at'])]
class Registration extends Model
{
    /** @use HasFactory<RegistrationFactory> */
    use HasFactory, HasStates;

    protected function casts(): array
    {
        return [
            'state' => RegistrationState::class,
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cancel and hand a freed seat to the next person on the waitlist.
     */
    public function cancel(): void
    {
        DB::transaction(function (): void {
            $freesSeat = $this->state->holdsSeat();
            $this->state->transitionTo(Cancelled::class);

            if ($freesSeat) {
                $this->event->promoteFromWaitlist();
            }
        });
    }
}
