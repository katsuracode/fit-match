<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Mail\ReservationConfirmedMail;
use App\Mail\TrainerReservationNoticeMail;
use App\Models\Reservation;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function createTrainerWithUser(int $duration = 60): Trainer
    {
        $trainerUser = User::factory()->create([
            'role' => UserRole::Trainer,
        ]);

        return Trainer::create([
            'user_id' => $trainerUser->id,
            'name' => $trainerUser->name,
            'area' => '渋谷区',
            'price' => 10000,
            'duration' => $duration,
            'message' => 'テスト用トレーナープロフィールです。',
        ]);
    }

    public function test_一般会員はトレーナーのセッションを予約できる(): void
    {
        Mail::fake();

        $trainer = $this->createTrainerWithUser(60);
        $user = User::factory()->create(['role' => UserRole::User]);
        $date = now()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($user)->post(route('trainers.reservations.store', $trainer), [
            'date' => $date,
            'time' => '10:00',
            'name' => $user->name,
            'email' => $user->email,
            'note' => '初回体験希望です。',
        ]);

        $reservation = Reservation::first();
        $this->assertNotNull($reservation);
        $response->assertRedirect(route('reservations.show', $reservation));

        $this->assertDatabaseHas('reservations', [
            'trainer_id' => $trainer->id,
            'user_id' => $user->id,
            'status' => ReservationStatus::Confirmed->value,
        ]);

        Mail::assertSent(ReservationConfirmedMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        Mail::assertSent(TrainerReservationNoticeMail::class, function ($mail) use ($trainer) {
            return $mail->hasTo($trainer->user->email);
        });
    }

    public function test_確定済み予約と時間帯が重複する予約はエラーになる(): void
    {
        $trainer = $this->createTrainerWithUser(60);
        $user1 = User::factory()->create(['role' => UserRole::User]);
        $user2 = User::factory()->create(['role' => UserRole::User]);
        $date = now()->addDays(3)->format('Y-m-d');

        // 10:00〜11:00 の確定済み予約を作成
        Reservation::create([
            'trainer_id' => $trainer->id,
            'user_id' => $user1->id,
            'reserved_at' => "{$date} 10:00:00",
            'name' => $user1->name,
            'email' => $user1->email,
            'status' => ReservationStatus::Confirmed,
        ]);

        // 10:30〜11:30（時間が被る枠）で別ユーザーが予約しようとする
        $response = $this->actingAs($user2)->post(route('trainers.reservations.store', $trainer), [
            'date' => $date,
            'time' => '10:30',
            'name' => $user2->name,
            'email' => $user2->email,
        ]);

        $response->assertSessionHasErrors('reserved_at');
        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_直後の連続枠やキャンセル済みの枠は予約できる(): void
    {
        $trainer = $this->createTrainerWithUser(60);
        $user1 = User::factory()->create(['role' => UserRole::User]);
        $user2 = User::factory()->create(['role' => UserRole::User]);
        $date = now()->addDays(3)->format('Y-m-d');

        // 10:00〜11:00 の確定済み予約
        Reservation::create([
            'trainer_id' => $trainer->id,
            'user_id' => $user1->id,
            'reserved_at' => "{$date} 10:00:00",
            'name' => $user1->name,
            'email' => $user1->email,
            'status' => ReservationStatus::Confirmed,
        ]);

        // 14:00〜15:00 のキャンセル済み予約
        Reservation::create([
            'trainer_id' => $trainer->id,
            'user_id' => $user1->id,
            'reserved_at' => "{$date} 14:00:00",
            'name' => $user1->name,
            'email' => $user1->email,
            'status' => ReservationStatus::Cancelled,
        ]);

        // 直後の 11:00〜12:00 を予約 → OK
        $this->actingAs($user2)
            ->post(route('trainers.reservations.store', $trainer), [
                'date' => $date,
                'time' => '11:00',
                'name' => $user2->name,
                'email' => $user2->email,
            ])
            ->assertSessionHasNoErrors();

        // キャンセル済みだった 14:00〜15:00 を再予約 → OK
        $this->actingAs($user2)
            ->post(route('trainers.reservations.store', $trainer), [
                'date' => $date,
                'time' => '14:00',
                'name' => $user2->name,
                'email' => $user2->email,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('reservations', 4);
    }

    public function test_トレーナーは自分自身のプロフィールには予約できない(): void
    {
        $trainer = $this->createTrainerWithUser(60);
        $date = now()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($trainer->user)->post(route('trainers.reservations.store', $trainer), [
            'date' => $date,
            'time' => '10:00',
            'name' => $trainer->name,
            'email' => $trainer->user->email,
        ]);

        $response->assertForbidden();
    }

    public function test_予約本人と担当トレーナーはキャンセルでき無関係な他人は403になる(): void
    {
        $trainer = $this->createTrainerWithUser(60);
        $booker = User::factory()->create(['role' => UserRole::User]);
        $otherUser = User::factory()->create(['role' => UserRole::User]);

        $reservation = Reservation::create([
            'trainer_id' => $trainer->id,
            'user_id' => $booker->id,
            'reserved_at' => now()->addDays(3)->setTime(10, 0),
            'name' => $booker->name,
            'email' => $booker->email,
            'status' => ReservationStatus::Confirmed,
        ]);

        // 無関係な他人はキャンセル不可（403）
        $this->actingAs($otherUser)
            ->patch(route('reservations.cancel', $reservation))
            ->assertForbidden();

        // 予約本人はキャンセル可能
        $this->actingAs($booker)
            ->patch(route('reservations.cancel', $reservation))
            ->assertRedirect(route('reservations.show', $reservation));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => ReservationStatus::Cancelled->value,
        ]);
    }
}
