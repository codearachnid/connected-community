<?php

namespace App\Models;

use App\Enums\CredentialType;
use App\Enums\EventCategory;
use App\States\Registration\Attended;
use App\States\Registration\Cancelled;
use App\States\Registration\Confirmed;
use App\States\Registration\Waitlisted;
use Database\Factories\EventFactory;
use DomainException;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['title', 'slug', 'summary', 'body', 'category', 'starts_at', 'ends_at', 'location_id', 'capacity', 'price_cents', 'members_only', 'requires_safety_class', 'registration_open', 'stream_url', 'published_at'])]
class Event extends Model implements HasMedia
{
    /** @use HasFactory<EventFactory> */
    use HasFactory, InteractsWithMedia;

    protected function casts(): array
    {
        return [
            'category' => EventCategory::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
            'price_cents' => 'integer',
            'members_only' => 'boolean',
            'requires_safety_class' => 'boolean',
            'registration_open' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $event): void {
            $event->slug ??= Str::slug($event->title.' '.$event->starts_at->format('Y-m-d'));
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * @return HasMany<Registration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function priceLabel(): string
    {
        return $this->price_cents > 0 ? Number::currency($this->price_cents / 100) : 'Free';
    }

    public function seatsTaken(): int
    {
        return $this->registrations()->whereState('state', [Confirmed::class, Attended::class])->count();
    }

    public function seatsRemaining(): ?int
    {
        return $this->capacity === null ? null : max(0, $this->capacity - $this->seatsTaken());
    }

    public function hasSeatAvailable(): bool
    {
        return $this->capacity === null || $this->seatsRemaining() > 0;
    }

    /**
     * Why this user cannot register, or null when they can.
     */
    public function ineligibilityReason(User $user): ?string
    {
        return match (true) {
            ! $this->registration_open => 'Registration is closed for this event.',
            $this->starts_at->isPast() => 'This event has already started.',
            $this->members_only && ! $user->isMember() => 'This event is for members. Join or renew to register.',
            $this->requires_safety_class && ! $user->hasValidCredential(CredentialType::SafetyClass) => 'Complete the safety class before registering for this event.',
            default => null,
        };
    }

    /**
     * Take a seat, or a waitlist spot when the event is full. Registering
     * again while already registered returns the existing registration.
     *
     * @throws DomainException when the user is not eligible
     */
    public function register(User $user): Registration
    {
        if ($reason = $this->ineligibilityReason($user)) {
            throw new DomainException($reason);
        }

        return DB::transaction(function () use ($user): Registration {
            // ponytail: row lock serialises seat counting on MySQL; SQLite ignores it (fine for tests/local).
            $event = static::query()->lockForUpdate()->findOrFail($this->getKey());
            $registration = $event->registrations()->firstOrNew(['user_id' => $user->getKey()]);

            if ($registration->exists && ! $registration->state->equals(Cancelled::class)) {
                return $registration;
            }

            $target = $event->hasSeatAvailable() ? Confirmed::class : Waitlisted::class;

            if (! $registration->exists) {
                $registration->state = $target;
                $registration->save();

                return $registration;
            }

            // Rejoining goes to the back of the waitlist queue.
            $registration->created_at = now();
            $registration->state->transitionTo($target);

            return $registration;
        });
    }

    /**
     * Fill free seats from the waitlist, first come first served.
     */
    public function promoteFromWaitlist(): void
    {
        while ($this->hasSeatAvailable()) {
            $next = $this->registrations()->whereState('state', Waitlisted::class)->oldest()->first();

            if ($next === null) {
                return;
            }

            $next->state->transitionTo(Confirmed::class);
        }
    }
}
