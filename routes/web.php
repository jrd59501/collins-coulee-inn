<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\FrontDeskController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// PUBLIC: anyone can see these, no login needed
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

// LOGGED IN ONLY: Laravel sends visitors to the login page first
Route::middleware(['auth', 'verified'])->group(function () {
    // After logging in, staff go to the front desk and guests go to their bookings
    Route::get('dashboard', function () {
        if (auth()->user()->isStaff()) {
            return redirect()->route('admin.front-desk');
        }

        return redirect()->route('reservations.index');
    })->name('dashboard');

    // Writing and deleting reviews
    Route::post('/activities/{activity}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // The list of rooms a guest is about to book
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/rooms/{room}/cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{index}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Booking and viewing reservations
    Route::get('/my-bookings', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');

    // Cancelling one room in a reservation
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Changing a room's dates
    Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::post('/bookings/{booking}/dates', [BookingController::class, 'update'])->name('bookings.update');

    // Paying with Stripe
    Route::post('/reservations/{reservation}/pay', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::get('/payments/success', [PaymentController::class, 'success'])->name('payments.success');
});

// STAFF ONLY: front desk and managers
Route::middleware(['auth', 'role:staff'])->prefix('admin')->group(function () {
    Route::get('/', [FrontDeskController::class, 'index'])->name('admin.front-desk');

    // Desk bookings for phone calls and walk-ins
    Route::get('/reservations/new', [AdminReservationController::class, 'create'])->name('admin.reservations.create');
    Route::post('/reservations', [AdminReservationController::class, 'store'])->name('admin.reservations.store');

    // Working with one reservation: payments, check in, check out
    Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])->name('admin.reservations.show');
    Route::post('/reservations/{reservation}/payments', [AdminReservationController::class, 'recordPayment'])->name('admin.reservations.payments');
    Route::post('/reservations/{reservation}/check-in', [AdminReservationController::class, 'checkIn'])->name('admin.reservations.check-in');
    Route::post('/reservations/{reservation}/check-out', [AdminReservationController::class, 'checkOut'])->name('admin.reservations.check-out');
});

require __DIR__.'/settings.php';