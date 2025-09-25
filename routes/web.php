<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;


Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified', 'role:admin|user'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:user|admin'])->prefix('user')->group(function () {
    Route::get('ticket', [TicketController::class, 'index'])->name('user.ticket');

    Route::get('create/ticket', [TicketController::class, 'create'])->name('user.create.ticket');
    Route::post('store/ticket', [TicketController::class, 'store'])->name('user.store.ticket');
    Route::get('show/ticket/{id}', [TicketController::class, 'show'])->name('user.show.ticket');

});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
