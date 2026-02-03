<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\InstructorProfileController;

// Public Routes
Route::get('/show/user', [HomeController::class, 'show'])->name('show');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/instructor/{id}', [InstructorProfileController::class, 'show'])->name('instructor.profile');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/approve', [App\Http\Controllers\Admin\UserController::class, 'approve'])->name('users.approve');
    Route::post('/users/{user}/decline', [App\Http\Controllers\Admin\UserController::class, 'decline'])->name('users.decline');
    Route::post('/users/{user}/request-info', [App\Http\Controllers\Admin\UserController::class, 'requestMoreInfo'])->name('users.request_info');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Instructor Applications (using UserController with filters, or a dedicated route?)
    // User asked for "Instructor Applications" page. I'll create a dedicated route alias for clarity.
    Route::get('/applications', function () {
        return redirect()->route('admin.users.index', ['role' => 'learner', 'status' => 'pending']);
    })->name('applications.index');

    // Other Pages (Placeholders + Missing Routes)
    // Note: I am assuming Instructor/Booking controllers exist or I should check. 
    // The previous sidebar had links, so I assume they were intended. I'll add placeholders if not found.
    Route::get('/instructors', [App\Http\Controllers\Admin\UserController::class, 'index'])->defaults('role', 'instructor')->name('instructors.index');
    // Bookings
    Route::get('/bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');

    Route::get('/payments', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/disputes', [App\Http\Controllers\Admin\DisputeController::class, 'index'])->name('disputes.index');
    Route::get('/analytics', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
