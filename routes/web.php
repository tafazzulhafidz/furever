<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// ── PUBLIC ──────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::resource('animals', AnimalController::class)->only(['index', 'show']);
Route::get('/animals/{animal}/modal', [AnimalController::class, 'modal'])->name('animals.modal');

// ── MIDTRANS WEBHOOK / NOTIFICATION ─────────────────────────────────────
// Diletakkan di luar auth middleware karena Midtrans yang akan mengakses URL ini.
Route::post('/midtrans/notification', [ShipmentController::class, 'notification'])
    ->name('midtrans.notification');

// ── AUTH (Breeze) ────────────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ── AUTHENTICATED USERS ──────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Redirect by role
    Route::get('/dashboard', function () {
        return auth()->user()->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    // User dashboard
    Route::get('/home', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User settings
    Route::get('/settings', [\App\Http\Controllers\UserSettingsController::class, 'index'])
        ->name('user.settings');

    Route::patch('/settings', [\App\Http\Controllers\UserSettingsController::class, 'update'])
        ->name('user.settings.update');

    // Adoptions
    Route::get('/adoptions/success/{animal}', function (\App\Models\Animal $animal) {
        return view('adoptions.success', compact('animal'));
    })->name('adoptions.success');

    Route::get('/adoptions/create/{animal}', [AdoptionController::class, 'create'])
        ->name('adoptions.create');

    Route::post('/animals/{animal}/adopt', [AdoptionController::class, 'store'])
        ->name('adoptions.store');

    Route::get('/adoptions/history', [AdoptionController::class, 'history'])
        ->name('adoptions.history');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist.index');

    Route::post('/wishlist/{animal}', [WishlistController::class, 'toggle'])
        ->name('wishlist.toggle');

    // Shipments
    Route::get('/shipments/cities', [ShipmentController::class, 'searchCity'])
        ->name('shipments.search-city');

    Route::post('/shipments/ongkir', [ShipmentController::class, 'checkOngkir'])
        ->name('shipments.check-ongkir');

    Route::get('/shipments/{adoption}/create', [ShipmentController::class, 'create'])
        ->name('shipments.create');

    Route::post('/shipments/{adoption}/store', [ShipmentController::class, 'store'])
        ->name('shipments.store');

    Route::get('/shipments/{shipment}/payment', [ShipmentController::class, 'payment'])
        ->name('shipments.payment');

    Route::get('/shipments/{shipment}/status', [ShipmentController::class, 'checkStatus'])
        ->name('shipments.check-status');
});

// ── ADMIN ────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Animals
    Route::get('/animals', [AnimalController::class, 'adminIndex'])
        ->name('animals.index');

    Route::get('/animals/create', [AnimalController::class, 'create'])
        ->name('animals.create');

    Route::post('/animals', [AnimalController::class, 'store'])
        ->name('animals.store');

    Route::get('/animals/{animal}/edit', [AnimalController::class, 'edit'])
        ->name('animals.edit');

    Route::put('/animals/{animal}', [AnimalController::class, 'update'])
        ->name('animals.update');

    Route::delete('/animals/{animal}', [AnimalController::class, 'destroy'])
        ->name('animals.destroy');

    // Adoptions
    Route::get('/adoptions', [AdoptionController::class, 'index'])
        ->name('adoptions.index');

    Route::patch('/adoptions/{adoption}/approve', [AdoptionController::class, 'approve'])
        ->name('adoptions.approve');

    Route::patch('/adoptions/{adoption}/reject', [AdoptionController::class, 'reject'])
        ->name('adoptions.reject');

    Route::get('/adoptions/{id}', [AdoptionController::class, 'show'])
        ->name('adoptions.show');

    // Users
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])
        ->name('users.index');

    Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])
        ->name('users.store');

    Route::patch('/users/{user}/toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggleAdmin'])
        ->name('users.toggle');

    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])
        ->name('users.destroy');

    // Laporan
    Route::get('/laporan', function () {
        return view('admin.laporan');
    })->name('laporan');
});