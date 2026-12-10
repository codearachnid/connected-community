<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Database\Factories\MembershipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One paid year of membership. Renewals add a new row, so the history
 * doubles as the dues ledger. Status is derived from the dates.
 */
#[Fillable(['user_id', 'membership_plan_id', 'starts_at', 'expires_at', 'cancelled_at', 'amount_cents', 'payment_method', 'reference', 'recorded_by'])]
class Membership extends Model
{
    /** @use HasFactory<MembershipFactory> */
    use HasFactory;

    /**
     * A lapsed member who rejoins within this many months keeps their
     * safety class and does not need to retake it.
     */
    public const REJOIN_GRACE_MONTHS = 12;

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'expires_at' => 'date',
            'cancelled_at' => 'datetime',
            'amount_cents' => 'integer',
            'payment_method' => PaymentMethod::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<MembershipPlan, $this>
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function isActive(): bool
    {
        return $this->cancelled_at === null
            && $this->starts_at->lte(today())
            && $this->expires_at->gte(today());
    }

    public function isWithinRejoinGrace(): bool
    {
        return ! $this->isActive()
            && $this->expires_at->copy()->addMonths(self::REJOIN_GRACE_MONTHS)->gte(today());
    }
}
