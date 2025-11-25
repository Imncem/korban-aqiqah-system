<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LivestockController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// When user visits '/', send them to the dashboard (auth middleware will
// automatically send guests to login).
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// All routes that require login
Route::middleware('auth')->group(function () {

    // Main dashboard – uses resources/views/dashboard.blade.php
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * Korban & Aqiqah dashboards
     * These filter livestock by ibadah = 'korban' or 'aqiqah'
     */
    Route::get('/korban', [LivestockController::class, 'indexKorban'])
        ->name('korban.index');

    Route::get('/aqiqah', [LivestockController::class, 'indexAqiqah'])
        ->name('aqiqah.index');

    /**
     * Livestock create/store
     * Ibadah is passed as a query parameter: ?ibadah=korban or ?ibadah=aqiqah
     */
    Route::get('/livestock/create', [LivestockController::class, 'create'])
        ->name('livestock.create');

    Route::post('/livestock', [LivestockController::class, 'store'])
        ->name('livestock.store');

    /**
     * Optional generic index if you ever want to see all animals
     */
    Route::get('/livestock', [LivestockController::class, 'index'])
        ->name('livestock.index');

    /**
     * Participants routes (per animal)
     */
    Route::get('/animals/{animal}/participants', [ParticipantController::class, 'index'])
        ->name('participants.index');

    Route::get('/animals/{animal}/participants/create', [ParticipantController::class, 'create'])
        ->name('participants.create');

    Route::post('/animals/{animal}/participants', [ParticipantController::class, 'store'])
        ->name('participants.store');

    /**
     * Slots management per animal
     */
    Route::get('/animals/{animal}/slots', [SlotController::class, 'index'])
        ->name('slots.index');

    Route::get('/slots/{slot}/edit', [SlotController::class, 'edit'])
        ->name('slots.edit');

    Route::patch('/slots/{slot}', [SlotController::class, 'update'])
        ->name('slots.update');

    /**
     * Payments per slot
     */
    Route::get('/slots/{slot}/payments', [PaymentController::class, 'index'])
        ->name('payments.index');

    Route::get('/slots/{slot}/payments/create', [PaymentController::class, 'create'])
        ->name('payments.create');

    Route::post('/slots/{slot}/payments', [PaymentController::class, 'store'])
        ->name('payments.store');
});

require __DIR__.'/auth.php';
