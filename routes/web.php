<?php

use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('activities', [ActivityController::class, 'index'])->name('activities.index');
    // One activity's page, open to everyone
Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
});

require __DIR__.'/settings.php';
