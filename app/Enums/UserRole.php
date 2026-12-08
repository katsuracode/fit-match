<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case Trainer = 'trainer';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::User => '一般会員',
            self::Trainer => 'トレーナー',
            self::Admin => '管理者',
        };
    }
}
