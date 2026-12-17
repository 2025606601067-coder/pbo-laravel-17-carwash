<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServicePackageController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\WashBayController;
use App\Http\Controllers\WashOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Transaksi & Live Antrean Bay (Admin & Petugas)
    Route::get('/orders', [WashOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [WashOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders/estimate', [WashOrderController::class, 'estimate'])->name('orders.estimate');
    Route::post('/orders', [WashOrderController::class, 'store'])->name('orders.store');
    Route::patch('/orders/{order}/status', [WashOrderController::class, 'updateStatus'])->name('orders.status');

    // Membership & Monitor Bay (Admin & Petugas)
    Route::resource('memberships', MembershipController::class)->except(['create', 'show', 'edit']);
    Route::get('/bays', [WashBayController::class, 'index'])->name('bays.index');

    // Master Data & Laporan (Khusus Role Admin)
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('vehicles', VehicleTypeController::class)->except(['create', 'show', 'edit']);
        Route::resource('packages', ServicePackageController::class)->except(['create', 'show', 'edit']);
        Route::post('/bays', [WashBayController::class, 'store'])->name('bays.store');
        Route::put('/bays/{bay}', [WashBayController::class, 'update'])->name('bays.update');
        Route::delete('/bays/{bay}', [WashBayController::class, 'destroy'])->name('bays.destroy');
        Route::resource('staff', StaffController::class)->except(['create', 'show', 'edit']);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});