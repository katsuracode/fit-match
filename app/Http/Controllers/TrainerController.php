<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TrainerController extends Controller
{
    public function index(Request $request)
    {
        $trainers = Trainer::query()
            ->search($request->input('keyword'), $request->input('area'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trainers.index', compact('trainers'));
    }

    public function create()
    {
        $this->authorize('create', Trainer::class);

        return view('trainers.create');
    }

    public function store(Request $request)
    {

        $this->authorize('create', Trainer::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'profile_image' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif',
            'area' => 'required|string|max:127',
            'price' => 'required|integer|min:0',
            'duration' => ['required', 'integer', Rule::in(Trainer::DURATIONS)],
            'message' => 'required|string|max:2047',

        ]);

        $validated['user_id'] = Auth::id();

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

    public function edit(Trainer $trainer)
    {
        $this->authorize('update', $trainer);

        return view('trainers.edit', compact('trainer'));
    }

    public function update(Request $request, Trainer $trainer)
    {
        $this->authorize('update', $trainer);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'profile_image' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif',
            'area' => 'required|string|max:127',
            'price' => 'required|integer|min:0',
            'duration' => ['required', 'integer', Rule::in(Trainer::DURATIONS)],
            'message' => 'required|string|max:2047',
        ]);

        if ($request->hasFile('profile_image')) {
            // 古い画像がローカル保存されていれば削除
            if ($trainer->profile_image && ! str_starts_with($trainer->profile_image, 'http')) {
                Storage::disk('public')->delete($trainer->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('trainers', 'public');
        }

        $trainer->update($validated);

        return redirect()
            ->route('trainers.show', $trainer)
            ->with('success', 'トレーナー情報を更新しました。');
    }

    public function destroy(Trainer $trainer)
    {
        $this->authorize('delete', $trainer);

        if ($trainer->profile_image && ! str_starts_with($trainer->profile_image, 'http')) {
            Storage::disk('public')->delete($trainer->profile_image);
        }

        $trainer->delete();

        return redirect()
            ->route('trainers.index')
            ->with('success', 'トレーナーを削除しました。');
    }
}
