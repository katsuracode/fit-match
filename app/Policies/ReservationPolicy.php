<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\Trainer;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->isAdmin()
            || $user->id === $reservation->user_id
            || $user->id === $reservation->trainer->user_id;
    }

    public function create(User $user, Trainer $trainer): bool
    {
        // 自分自身のトレーナープロフィールへの予約は不可
        return $user->id !== $trainer->user_id;
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        if (! $reservation->canBeCancelled()) {
            return false;
        }

        return $user->isAdmin()
            || $user->id === $reservation->user_id
            || $user->id === $reservation->trainer->user_id;
    }
}
