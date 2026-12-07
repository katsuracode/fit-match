<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainerController extends Controller
{
    public function index(Request $request)
    {
        $trainers = Trainer::query()
            ->search($request->input('keyword'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trainers.index', compact('trainers'));
    }

    public function create()
    {
        return view('trainers.create');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'profile_image' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif',
            'area' => 'required|string|max:127',
            'price' => 'required|integer:min:0',
            'duration' => ['required', 'integer', Rule::in(Trainer::DURATIONS)],
            'message' => 'required|string|max:2047',

        ]);

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('trainers', 'public');
        }

        $trainer = Trainer::create($validated);

        return redirect()->route('trainers.show', $trainer);
    }

    public function show(Trainer $trainer)
    {
        return view('trainers.show', compact('trainer'));
    }
}
