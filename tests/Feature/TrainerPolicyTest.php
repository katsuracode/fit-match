<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainerPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_トレーナーはプロフィールを1件作成でき2件目は403になる(): void
    {
        $trainerUser = User::factory()->create(['role' => UserRole::Trainer]);

        // 1件目の登録は成功
        $this->actingAs($trainerUser)
            ->post(route('trainers.store'), [
                'name' => 'テスト トレーナー',
                'area' => '新宿区',
                'price' => 8000,
                'duration' => 60,
                'message' => 'よろしくお願いします。',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('trainers', 1);

        // 2件目の新規登録画面・保存処理は 403
        $this->actingAs($trainerUser)
            ->get(route('trainers.create'))
            ->assertForbidden();
    }

    public function test_一般会員はトレーナープロフィールを作成できない(): void
    {
        $user = User::factory()->create(['role' => UserRole::User]);

        $this->actingAs($user)
            ->get(route('trainers.create'))
            ->assertForbidden();
    }

    public function test_他のトレーナーのプロフィールは編集および削除できない(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Trainer]);
        $otherTrainer = User::factory()->create(['role' => UserRole::Trainer]);

        $trainer = Trainer::create([
            'user_id' => $owner->id,
            'name' => $owner->name,
            'area' => '渋谷区',
            'price' => 10000,
            'duration' => 60,
            'message' => '元メッセージ',
        ]);

        // 他人は編集・削除が 403
        $this->actingAs($otherTrainer)
            ->put(route('trainers.update', $trainer), [
                'name' => '改ざん',
                'area' => '港区',
                'price' => 5000,
                'duration' => 60,
                'message' => '改ざんメッセージ',
            ])
            ->assertForbidden();

        $this->actingAs($otherTrainer)
            ->delete(route('trainers.destroy', $trainer))
            ->assertForbidden();

        // 本人は編集できる
        $this->actingAs($owner)
            ->put(route('trainers.update', $trainer), [
                'name' => $owner->name,
                'area' => '品川区',
                'price' => 12000,
                'duration' => 60,
                'message' => '更新メッセージ',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('trainers', [
            'id' => $trainer->id,
            'area' => '品川区',
            'price' => 12000,
        ]);
    }
}
