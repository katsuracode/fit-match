<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'trainer_id',
    'user_id',
    'reserved_at',
    'name',
    'email',
    'note',
    'status',

])]

class Reservation extends Model
{
    protected function casts(): array
    {

        return [
            'reserved_at' => 'datetime',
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

    protected function endAt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->reserved_at->copy()->addMinutes($this->trainer->duration)
        );
    }
}
