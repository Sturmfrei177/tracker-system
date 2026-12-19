<?php

use App\Http\Controllers\InstrumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InstrumentController::class, 'home'])
    ->name('home');

Route::get('/instruments', [InstrumentController::class, 'index'])
    ->name('instruments.index');

Route::get('/instruments/{id}', [InstrumentController::class, 'show'])
    ->name('instruments.show');
