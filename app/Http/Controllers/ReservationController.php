<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('trainer')
            ->latest('reserved_at')
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function create(Trainer $trainer)
    {
        return view('reservations.create', compact('trainer'));
    }

    public function store(Request $request, Trainer $trainer)
    {
        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'note' => 'nullable|string|max:1023',
        ]);

        $reservedAt = Carbon::parse("{$validated['date']} {$validated['time']}");

        if ($reservedAt->isPast()) {
            return back()
                ->withErrors(['reserved_at' => '現在時刻より後の日時を選択してください。'])
                ->withInput();
        }

        $reservation = $trainer->reservations()->create([
            'reserved_at' => $reservedAt,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'note' => $validated['note'],
        ]);

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', '予約が完了しました。');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('trainer');

        return view('reservations.show', compact('reservation'));
    }
}
