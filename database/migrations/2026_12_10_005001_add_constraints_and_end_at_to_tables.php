<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            $table->unique('user_id');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->dateTime('end_at')->nullable()->after('reserved_at');
            $table->index(['trainer_id', 'status', 'reserved_at', 'end_at'], 'reservations_overlap_idx');
            $table->index('user_id');
        });

        // 既存の予約レコードがあれば、現在のトレーナー所要時間から end_at を補完
        DB::table('reservations')
            ->join('trainers', 'reservations.trainer_id', '=', 'trainers.id')
            ->whereNull('reservations.end_at')
            ->get(['reservations.id', 'reservations.reserved_at', 'trainers.duration'])
            ->each(function ($row) {
                $endAt = Carbon::parse($row->reserved_at)->addMinutes($row->duration);
                DB::table('reservations')->where('id', $row->id)->update(['end_at' => $endAt]);
            });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropIndex('reservations_overlap_idx');
            $table->dropIndex(['user_id']);
            $table->dropColumn('end_at');
        });

        Schema::table('trainers', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });
    }
};
