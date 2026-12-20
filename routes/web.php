<?php

use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InstrumentController::class, 'home'])
    ->name('home');

// Each line makes all seven addresses: list, add, save, view, edit, update, delete.
Route::resource('instruments', InstrumentController::class);
Route::resource('sections', SectionController::class);
