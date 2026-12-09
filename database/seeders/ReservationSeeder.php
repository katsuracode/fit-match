<?php

namespace Database\Seeders;

use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Models\Reservation;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $trainers = Trainer::all();
        $users = User::where('role', UserRole::User)->get();

        if ($trainers->isEmpty() || $users->isEmpty()) {
            return;
        }

        $notes = [
            '運動不足解消と体力づくりが目的です。よろしくお願いします。',
            '週1回ペースで継続したいと考えています。まずは体験からお願いします。',
            'デスクワークによる肩こり・腰痛改善を中心に指導してほしいです。',
            '3ヶ月後のイベントに向けて引き締めたいです。',
            '筋トレ初心者なので、フォームの基礎から丁寧に教えていただきたいです。',
            null,
            null,
        ];

        $demoUser = $users->firstWhere('email', 'hanako@test.com') ?? $users->first();
        $demoTrainer = $trainers->first();

        // 動作確認用：会員 花子 → トレーナー 健太 への予約を2件作成
        for ($i = 1; $i <= 2; $i++) {
            $reservedAt = now()->addDays($i * 3)->setTime(10 + $i, 0);

            Reservation::create([
                'trainer_id' => $demoTrainer->id,
                'user_id' => $demoUser->id,
                'reserved_at' => $reservedAt,
                'end_at' => $reservedAt->copy()->addMinutes($demoTrainer->duration),
                'name' => $demoUser->name,
                'email' => $demoUser->email,
                'note' => $notes[$i - 1],
                'status' => ReservationStatus::Confirmed,
            ]);
        }

        // 重複しないランダム予約を8件作成
        $created = 0;
        $attempts = 0;
        while ($created < 8 && $attempts < 30) {
            $attempts++;
            $trainer = $trainers->random();
            $user = $users->random();
            $reservedAt = now()
                ->addDays(fake()->numberBetween(1, 30))
                ->setTime(fake()->numberBetween(10, 19), 0);

            if ($trainer->hasOverlappingReservation($reservedAt)) {
                continue;
            }

            Reservation::create([
                'trainer_id' => $trainer->id,
                'user_id' => $user->id,
                'reserved_at' => $reservedAt,
                'end_at' => $reservedAt->copy()->addMinutes($trainer->duration),
                'name' => $user->name,
                'email' => $user->email,
                'note' => fake()->randomElement($notes),
                'status' => ReservationStatus::Confirmed,
            ]);
            $created++;
        }
    }
}
