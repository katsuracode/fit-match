<?php

namespace App\Http\Controllers;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Reservation::class);

        $user = Auth::user();
        $query = Reservation::with(['trainer', 'user'])->latest('reserved_at');

        if ($user->isTrainer()) {
            // トレーナー：自分宛ての予約のみ
            $query->whereHas('trainer', fn ($q) => $q->where('user_id', $user->id));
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

        return view('reservations.create', compact('trainer'));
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

        $reservation = $trainer->reservations()->create([
            'user_id' => Auth::id(),
            'reserved_at' => $reservedAt,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'note' => $validated['note'],
            'status' => ReservationStatus::Confirmed,
        ]);

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', '予約が完了しました。');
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
