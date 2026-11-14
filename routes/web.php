<?php

use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('activities', [ActivityController::class, 'index'])->name('activities.index');
    
});

require __DIR__.'/settings.php';
