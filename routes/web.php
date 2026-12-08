<?php

use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('trainers.index'));
Route::resource('trainers', TrainerController::class);

Route::resource('trainers.reservations', ReservationController::class)
    ->only(['create', 'store', 'show'])
    ->shallow();
Route::get('/reservations', [ReservationController::class, 'index'])
    ->name('reservations.index');
