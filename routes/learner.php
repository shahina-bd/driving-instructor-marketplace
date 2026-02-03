<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Learner\DashboardController;
use App\Http\Controllers\Learner\BookingController;

Route::middleware(['auth'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
});
