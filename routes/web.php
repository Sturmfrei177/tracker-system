<?php

use App\Http\Controllers\InstrumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InstrumentController::class, 'home'])
    ->name('home');

// One line for all seven instrument addresses: list, add, save, view, edit, update, delete.
Route::resource('instruments', InstrumentController::class);
