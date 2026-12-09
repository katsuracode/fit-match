<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable([
    'trainer_id',
    'user_id',
    'reserved_at',
    'end_at',
    'name',
    'email',
    'note',
    'status',
])]

class Reservation extends Model
{
    protected static function booted(): void
    {
        static::saving(function (Reservation $reservation) {
            if (! $reservation->end_at && $reservation->reserved_at && $reservation->trainer_id) {
                $duration = Trainer::whereKey($reservation->trainer_id)->value('duration');

                if ($duration) {
                    $reservation->end_at = Carbon::parse($reservation->reserved_at)->addMinutes($duration);
                }
            }
        });
    }

    protected function casts(): array
    {
        return [
            'reserved_at' => 'datetime',
            'end_at' => 'datetime',
            'status' => ReservationStatus::class,
        ];
    }

    public function isCancelled(): bool
    {
        return $this->status === ReservationStatus::Cancelled;
    }

    public function canBeCancelled(): bool
    {
        return ! $this->isCancelled() && $this->reserved_at->isFuture();
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
