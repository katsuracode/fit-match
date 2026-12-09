<?php

namespace App\Http\Controllers;

use App\Enums\ReservationStatus;
use App\Mail\ReservationConfirmedMail;
use App\Mail\TrainerReservationNoticeMail;
use App\Models\Reservation;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Reservation::class);

        $user = Auth::user();
        $query = Reservation::with(['trainer', 'user'])->latest('reserved_at');

        if ($user->isTrainer()) {
            // トレーナー：自分宛ての予約、または自分が予約者として申し込んだ予約
            $query->where(function ($q) use ($user) {
                $q->whereHas('trainer', fn ($tq) => $tq->where('user_id', $user->id))
                    ->orWhere('user_id', $user->id);
            });
        } elseif ($user->isUser()) {
            // 一般会員：自分の予約のみ
            $query->where('user_id', $user->id);
        }

        $reservations = $query->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function create(Trainer $trainer)
    {
        $this->authorize('create', [Reservation::class, $trainer]);

        $bookedReservations = $trainer->reservations()
            ->where('status', ReservationStatus::Confirmed)
            ->where('reserved_at', '>=', now()->startOfDay())
            ->orderBy('reserved_at')
            ->get();

        return view('reservations.create', compact('trainer', 'bookedReservations'));
    }

    public function store(Request $request, Trainer $trainer)
    {
        $this->authorize('create', [Reservation::class, $trainer]);

        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'note' => 'nullable|string|max:1000',
        ]);

        $reservedAt = Carbon::parse("{$validated['date']} {$validated['time']}");

        if ($reservedAt->isPast()) {
            return back()
                ->withErrors(['reserved_at' => '現在時刻より後の日時を選択してください。'])
                ->withInput();
        }

        $reservation = DB::transaction(function () use ($trainer, $reservedAt, $validated) {
            $lockedTrainer = Trainer::whereKey($trainer->id)->lockForUpdate()->firstOrFail();

            if ($lockedTrainer->hasOverlappingReservation($reservedAt)) {
                return null;
            }

            return $lockedTrainer->reservations()->create([
                'user_id' => Auth::id(),
                'reserved_at' => $reservedAt,
                'end_at' => $reservedAt->copy()->addMinutes($lockedTrainer->duration),
                'name' => $validated['name'],
                'email' => $validated['email'],
                'note' => $validated['note'] ?? null,
                'status' => ReservationStatus::Confirmed,
            ]);
        });

        if (! $reservation) {
            $endTime = $reservedAt->copy()->addMinutes($trainer->duration)->format('H:i');

            return back()
                ->withErrors([
                    'reserved_at' => "選択された時間帯（{$reservedAt->format('Y/m/d H:i')}〜{$endTime}）は既に予約が入っています。別の時間帯を選択してください。",
                ])
                ->withInput();
        }

        // 予約確定後にメール送信（SMTP障害等で予約完了画面が500エラーにならないよう保護）
        $mailSent = true;
        try {
            Mail::to($reservation->email)->send(new ReservationConfirmedMail($reservation));

            if ($trainer->user?->email) {
                Mail::to($trainer->user->email)->send(new TrainerReservationNoticeMail($reservation));
            }
        } catch (\Throwable $e) {
            $mailSent = false;
            Log::error('予約通知メールの送信に失敗しました', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }

        $message = $mailSent
            ? '予約が完了しました。確認メールを送信しました。'
            : '予約が完了しました。（確認メールの送信に失敗したため、本画面で予約内容をご確認ください）';

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', $message);
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('trainer');
        $this->authorize('view', $reservation);

        return view('reservations.show', compact('reservation'));
    }

    public function cancel(Reservation $reservation)
    {
        $reservation->load('trainer');
        $this->authorize('cancel', $reservation);

        $reservation->update([
            'status' => ReservationStatus::Cancelled,
        ]);

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', '予約をキャンセルしました。');
    }
}
