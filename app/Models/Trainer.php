<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable([
    'user_id',
    'name',
    'profile_image',
    'area',
    'price',
    'duration',
    'message',
])]

class Trainer extends Model
{
    public const DURATIONS = [30, 45, 60, 90, 120];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasOverlappingReservation(Carbon $startAt): bool
    {
        $endAt = $startAt->copy()->addMinutes($this->duration);

        return $this->reservations()
            ->where('status', ReservationStatus::Confirmed)
            ->whereBetween('reserved_at', [
                $startAt->copy()->subDay(),
                $endAt->copy()->addDay(),
            ])
            ->get()
            ->contains(function (Reservation $reservation) use ($startAt, $endAt) {
                $existingStart = $reservation->reserved_at;
                $existingEnd = $existingStart->copy()->addMinutes($this->duration);

                return $existingStart->lt($endAt) && $existingEnd->gt($startAt);
            });
    }

    #[Scope]
    protected function search(Builder $query, ?string $keyword, ?string $area = null): Builder
    {
        if (filled($keyword)) {
            $escapedKeyword = '%'.addcslashes($keyword, '%_\\').'%';
            $query->where(function (Builder $q) use ($escapedKeyword) {
                $q->where('name', 'like', $escapedKeyword)
                    ->orWhere('area', 'like', $escapedKeyword)
                    ->orWhere('message', 'like', $escapedKeyword);
            });
        }

        if (filled($area)) {
            $escapedArea = '%'.addcslashes($area, '%_\\').'%';
            $query->where('area', 'like', $escapedArea);
        }

        return $query;
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->profile_image) {
                    return 'https://placehold.co/300x300?text=No+Image';
                }

                return str_starts_with($this->profile_image, 'http')
                    ? $this->profile_image
                    : asset('storage/'.$this->profile_image);
            }
        );
    }
}
