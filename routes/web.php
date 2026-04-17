<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RsvpController;

Route::get('/', function () {
    $weddingDateDisplay = 'December 31, 2024';
    $weddingTimeDisplay = '2:00 PM';
    $weddingDateStr = 'December 31, 2024 14:00:00';
    return view('welcome', compact('weddingDateDisplay', 'weddingTimeDisplay', 'weddingDateStr'));
});

Route::post('/rsvp', [RsvpController::class, 'store'])->name('rsvp.store');
