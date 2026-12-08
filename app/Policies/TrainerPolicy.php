<?php

namespace App\Policies;

use App\Models\Trainer;
use App\Models\User;

class TrainerPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Trainer $trainer): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        // 管理者、またはプロフィール未作成のトレーナーのみ登録可能
        return $user->isAdmin() || ($user->isTrainer() && $user->trainer()->doesntExist());
    }

    public function update(User $user, Trainer $trainer): bool
    {
        return $user->isAdmin() || $user->id === $trainer->user_id;
    }

    public function delete(User $user, Trainer $trainer): bool
    {
        return $user->isAdmin() || $user->id === $trainer->user_id;
    }
}
