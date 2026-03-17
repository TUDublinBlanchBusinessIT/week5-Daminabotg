<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('members', App\Http\Controllers\MemberController::class);


Route::resource('courts', App\Http\Controllers\CourtController::class);


Route::resource('bookings', App\Http\Controllers\BookingController::class);
