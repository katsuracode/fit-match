<?php

use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('trainers.index'));
Route::resource('trainers', TrainerController::class);
