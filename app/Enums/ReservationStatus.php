<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Confirmed => '予約確定',
            self::Cancelled => 'キャンセル済み',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Confirmed => 'bg-green-100 text-green-700',
            self::Cancelled => 'bg-gray-100 text-gray-500',
        };
    }
}
