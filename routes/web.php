<?php

use App\Http\Controllers\ActivityBookingController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FrontDeskController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\TrashController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RoomController;
use App\Models\Activity;
use App\Models\Faq;
use App\Models\Room;
use Illuminate\Support\Facades\Route;

// Home page: the four kinds of rooms and a few things to do
Route::get('/', function () {
    $names = [
        'basic-1' => 'Queen rooms',
        'basic-2' => 'Two-queen rooms',
        'suite-1' => 'King suites',
        'suite-2' => 'Family suites',
    ];

    $roomKinds = [];
    foreach ($names as $key => $label) {
        [$type, $beds] = explode('-', $key);
        $rooms = Room::where('is_active', true)->where('type', $type)->where('beds', $beds)->orderBy('price_per_night')->get();

        if ($rooms->isNotEmpty()) {
            $roomKinds[] = ['label' => $label, 'room' => $rooms->first(), 'from' => $rooms->min('price_per_night')];
        }
    }

    return view('home', [
        'roomKinds' => $roomKinds,
        'activities' => Activity::where('is_active', true)->orderBy('name')->take(4)->get(),
    ]);
})->name('home');

// Every farm photo, with words for screen readers
Route::view('/photos', 'gallery', [
    'photos' => [
        'inn-front' => 'The inn, a two-story gray farmhouse on the prairie',
        'inn-back' => 'Back of the inn with the yard, deck stairs and the shop',
        'round-barn-winter' => 'The red round barn in the snow',
        'round-barn-sunrise' => 'The red round barn at sunrise',
        'round-barn-plane' => 'Crop duster flying over the round barn at sunset',
        'round-barn-day' => 'The round barn on a clear day',
        'round-barn' => 'Red round barn with a storm coming in',
        'round-barn-old' => 'The round barn before the new roof',
        'hunters-pond' => 'Two hunters and a dog walking to the pond',
        'gravel-road' => 'Gravel road to the farm with the mountains behind',
        'power-line-wheat' => 'Wheat field under storm clouds',
        'coulee-spring' => 'Creek winding through the coulee in spring',
        'atvs' => 'Two four-wheelers on the prairie',
        'pheasant-dog' => 'Hound with the day\'s pheasants',
        'winter-river' => 'The river in winter',
        'wheat-field-sky' => 'Wheat field under a big sky',
        'combine-harvest' => 'Combine harvesting wheat',
        'coulee-creek' => 'Creek winding through the coulee',
        'coulee-fall' => 'Yellow cottonwoods in the coulee in fall',
        'sunset-mountains' => 'Pink sunset over the Rocky Mountain Front',
        'mule-deer' => 'Mule deer buck at dusk',
        'field-sunset' => 'Sun setting over the field with tractors',
        'grain-bins' => 'Grain bins under a blue sky',
        'old-tractor' => 'Old tractor with a loader by the fuel tanks',
        'weather-vane' => 'Weather vane on a fence post',
        'coulee-grass' => 'Prairie grass at the edge of the coulee',
        'pasture-view' => 'Green pasture from the porch',
    ],
])->name('gallery');

// PUBLIC: anyone can see these, no login needed
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

// The questions page. The manager edits these in the admin area
Route::get('/faq', function () {
    return view('faq', ['faqs' => Faq::orderBy('sort_order')->get()]);
})->name('faq');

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

    // Change name, email, or password
    Route::view('/account', 'account')->name('account');

    // GUESTS ONLY: staff get sent to the front desk instead of booking for themselves
    Route::middleware('role:guest')->group(function () {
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

        // Adding and cancelling activities on a stay
        Route::post('/activities/{activity}/book', [ActivityBookingController::class, 'store'])->name('activity-bookings.store');
        Route::post('/activity-bookings/{activityBooking}/cancel', [ActivityBookingController::class, 'cancel'])->name('activity-bookings.cancel');

        // Paying with Stripe
        Route::post('/reservations/{reservation}/pay', [PaymentController::class, 'checkout'])->name('payments.checkout');
        Route::get('/payments/success', [PaymentController::class, 'success'])->name('payments.success');
    });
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

    // Extras, no-shows, and rebooking
    Route::post('/reservations/{reservation}/charges', [AdminReservationController::class, 'addCharge'])->name('admin.reservations.charges');
    Route::post('/reservations/{reservation}/no-show', [AdminReservationController::class, 'noShow'])->name('admin.reservations.no-show');
    Route::post('/reservations/{reservation}/rebook', [AdminReservationController::class, 'rebook'])->name('admin.reservations.rebook');

    // Maintenance: block rooms for repairs and keep a log
    Route::get('/rooms', [MaintenanceController::class, 'index'])->name('admin.rooms.index');
    Route::get('/rooms/{room}', [MaintenanceController::class, 'show'])->name('admin.rooms.show');
    Route::post('/rooms/{room}/blocks', [MaintenanceController::class, 'store'])->name('admin.rooms.blocks.store');
    Route::post('/blocks/{block}/fix', [MaintenanceController::class, 'fix'])->name('admin.blocks.fix');

    // Activities: front desk can see them all and hide or show them
    Route::get('/activities', [AdminActivityController::class, 'index'])->name('admin.activities.index');
    Route::post('/activities/{activity}/toggle', [AdminActivityController::class, 'toggle'])->name('admin.activities.toggle');

    // MANAGER ONLY: everything below this line
    Route::middleware('role:manager')->group(function () {
        // Adding, editing, and deleting activities and reviews
        Route::get('/activities/new', [AdminActivityController::class, 'create'])->name('admin.activities.create');
        Route::post('/activities', [AdminActivityController::class, 'store'])->name('admin.activities.store');
        Route::get('/activities/{activity}/edit', [AdminActivityController::class, 'edit'])->name('admin.activities.edit');
        Route::put('/activities/{activity}', [AdminActivityController::class, 'update'])->name('admin.activities.update');
        Route::delete('/activities/{activity}', [AdminActivityController::class, 'destroy'])->name('admin.activities.destroy');
        Route::delete('/reviews/{review}', [AdminActivityController::class, 'destroyReview'])->name('admin.reviews.destroy');

        // FAQ editor
        Route::get('/faq', [AdminFaqController::class, 'index'])->name('admin.faqs.index');
        Route::post('/faq', [AdminFaqController::class, 'store'])->name('admin.faqs.store');
        Route::put('/faq/{faq}', [AdminFaqController::class, 'update'])->name('admin.faqs.update');
        Route::delete('/faq/{faq}', [AdminFaqController::class, 'destroy'])->name('admin.faqs.destroy');

        // Staff accounts
        Route::get('/staff', [StaffController::class, 'index'])->name('admin.staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('admin.staff.store');
        Route::put('/staff/{user}', [StaffController::class, 'update'])->name('admin.staff.update');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('admin.staff.destroy');

        // Money rules and seasons
        Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
        Route::post('/seasons', [SettingsController::class, 'storeSeason'])->name('admin.seasons.store');
        Route::put('/seasons/{season}', [SettingsController::class, 'updateSeason'])->name('admin.seasons.update');
        Route::delete('/seasons/{season}', [SettingsController::class, 'destroySeason'])->name('admin.seasons.destroy');

        // Trash
        Route::get('/trash', [TrashController::class, 'index'])->name('admin.trash.index');
        Route::post('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('admin.trash.restore');

        // Monthly reports
        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    });
});
