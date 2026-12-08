<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Trainer;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $trainerIds = Trainer::pluck('id');

        if ($trainerIds->isEmpty()) {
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

        for ($i = 0; $i < 10; $i++) {
            $reservedAt = now()
                ->addDays(fake()->numberBetween(1, 30))
                ->setTime(fake()->numberBetween(10, 19), 0);

            Reservation::create([
                'trainer_id' => $trainerIds->random(),
                'reserved_at' => $reservedAt,
                'name' => fake('ja_JP')->name(),
                'email' => fake()->safeEmail(),
                'note' => fake()->randomElement($notes),
                'status' => 'confirmed',
            ]);
        }
    }
}