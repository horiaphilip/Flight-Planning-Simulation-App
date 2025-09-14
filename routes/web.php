<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

Route::get('/', [MyController::class, 'login']);

Route::get('/login', [MyController::class, 'login'])->name('login');
Route::post('/login', [MyController::class, 'doLogin'])->name('auth.login');

Route::get('/create', [MyController::class, 'createForm'])->name('register.form');
Route::post('/create', [MyController::class, 'create'])->name('auth.createLogin');

Route::delete('/logout', [MyController::class, 'logout'])->name('auth.logout');

Route::middleware(['auth', 'role:user'])->name('user.')->group(function () {

    Route::get('/account', [UserController::class, 'account'])->name('account');

    Route::get('/flights', [UserController::class, 'searchFlights'])->name('flights.search');
    Route::post('/flights/book', [UserController::class, 'bookFlight'])->name('flights.book');

    Route::get('/bookings/{booking}', [UserController::class, 'showBooking'])->name('bookings.show');

    Route::post('/cart/add', [UserController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [UserController::class, 'viewCart'])->name('cart.view');
    Route::get('/cart/remove/{id}', [UserController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/checkout', [UserController::class, 'checkoutCart'])->name('cart.checkout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/admin/create-flight', [AdminController::class, 'createFlight'])->name('admin.create.flight');
    Route::post('/admin/store-flight', [AdminController::class, 'storeFlight'])->name('admin.store.flight');

    Route::get('/admin/edit-flight/{id}', [AdminController::class, 'editFlight'])->name('admin.edit.flight');
    Route::put('/admin/update-flight/{id}', [AdminController::class, 'updateFlight'])->name('admin.update.flight');

    Route::delete('/admin/delete-flight/{id}', [AdminController::class, 'deleteFlight'])->name('admin.delete.flight');

    Route::get('/admin/reservations', [AdminController::class, 'allReservations'])->name('admin.all.reservations');

    Route::get('/admin/list-flights', [AdminController::class, 'listFlights'])->name('admin.flights');

    Route::get('/admin/list-flights', [AdminController::class, 'listFlights'])->name('admin.list.flights');
});
