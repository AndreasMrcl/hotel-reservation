<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// AUTH
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/signin', [AuthController::class, 'signin'])->name('signin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::fallback(function () {
    return view('errors.404');
});

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

    // ROOM (Kelola Kamar)
    Route::get('/room', [RoomController::class, 'index'])->name('room');
    Route::post('/postroom', [RoomController::class, 'store'])->name('postroom');
    Route::put('/room/{id}/update', [RoomController::class, 'update'])->name('updateroom');
    Route::put('/room/{id}/status', [RoomController::class, 'updateStatus'])->name('updatestatusroom');
    Route::delete('/room/{id}/delete', [RoomController::class, 'destroy'])->name('delroom');

    // RESERVATION (Kelola Reservasi)
    Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation');
    Route::post('/postreservation', [ReservationController::class, 'store'])->name('postreservation');
    Route::put('/reservation/{id}/update', [ReservationController::class, 'update'])->name('updatereservation');
    Route::delete('/reservation/{id}/delete', [ReservationController::class, 'destroy'])->name('delreservation');

    // TRANSACTION (Kelola Transaksi)
    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction');
    Route::post('/posttransaction', [TransactionController::class, 'store'])->name('posttransaction');
    Route::put('/transaction/{id}/update', [TransactionController::class, 'update'])->name('updatetransaction');
    Route::delete('/transaction/{id}/delete', [TransactionController::class, 'destroy'])->name('deltransaction');

    // USER (Kelola Staf)
    Route::middleware('role:owner,manager,supervisor')->group(function () {
        Route::get('/user', [UserController::class, 'index'])->name('user');
        Route::post('/postuser', [UserController::class, 'store'])->name('postuser');
        Route::put('/user/{id}/update', [UserController::class, 'update'])->name('updateuser');
        Route::delete('/user/{id}/delete', [UserController::class, 'destroy'])->name('deluser');
    });

    // REPORT (Laporan)
    Route::get('/report', [ReportController::class, 'index'])->name('report');
    Route::post('/report/okupansi', [ReportController::class, 'generateOkupansi'])->name('postreportokupansi');
    Route::delete('/report/{id}/delete', [ReportController::class, 'destroy'])->name('delreport');

    // ACTIVITY LOG
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activityLog');
});
