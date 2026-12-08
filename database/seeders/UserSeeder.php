<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 管理者（動作確認用）
        User::factory()->create([
            'name' => '管理者 太郎',
            'email' => 'admin@example.com',
            'role' => UserRole::Admin,
        ]);

        // 2. トレーナー（動作確認用）
        User::factory()->create([
            'name' => 'トレーナー 健太',
            'email' => 'trainer@example.com',
            'role' => UserRole::Trainer,
        ]);

        // 3. 一般会員（動作確認用）
        User::factory()->create([
            'name' => '会員 花子',
            'email' => 'user@example.com',
            'role' => UserRole::User,
        ]);

        // 4. その他の一般会員ダミー（5名）
        User::factory(5)->create([
            'role' => UserRole::User,
        ]);
    }
}
