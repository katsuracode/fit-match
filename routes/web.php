<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TrainerController;
use App\Models\Trainer;
use Illuminate\Support\Facades\Route;

// トップページ
Route::get('/', function () {
    $featuredTrainers = Trainer::latest()->take(3)->get();

    return view('home', compact('featuredTrainers'));
})->name('home');

// ログイン必須の操作
Route::middleware('auth')->group(function () {
    Route::resource('trainers', TrainerController::class)
        ->except(['index', 'show']);

    Route::resource('trainers.reservations', ReservationController::class)
        ->only(['create', 'store', 'show'])
        ->shallow();

    Route::get('/reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
        ->name('reservations.cancel');
});

// 未ログインでも閲覧可能な公開ページ
Route::resource('trainers', TrainerController::class)
    ->only(['index', 'show']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
