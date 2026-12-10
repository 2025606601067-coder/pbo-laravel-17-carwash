<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\WashTransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transactions', [WashTransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [WashTransactionController::class, 'store'])->name('transactions.store');
    Route::patch('/transactions/{transaction}/status', [WashTransactionController::class, 'updateStatus'])->name('transactions.status');

    Route::middleware('role:admin')->group(function () {
        Route::delete('/transactions/{transaction}', [WashTransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::get('/reports', [WashTransactionController::class, 'report'])->name('reports.index');

        Route::get('/master', [MasterDataController::class, 'index'])->name('master.index');
        Route::post('/master/vehicles', [MasterDataController::class, 'storeVehicle'])->name('master.vehicles.store');
        Route::delete('/master/vehicles/{vehicleType}', [MasterDataController::class, 'deleteVehicle'])->name('master.vehicles.destroy');
        Route::post('/master/packages', [MasterDataController::class, 'storePackage'])->name('master.packages.store');
        Route::delete('/master/packages/{servicePackage}', [MasterDataController::class, 'deletePackage'])->name('master.packages.destroy');
        Route::post('/master/staffs', [MasterDataController::class, 'storeStaff'])->name('master.staffs.store');
        Route::delete('/master/staffs/{staff}', [MasterDataController::class, 'deleteStaff'])->name('master.staffs.destroy');
        Route::post('/master/members', [MasterDataController::class, 'storeMember'])->name('master.members.store');
        Route::delete('/master/members/{membership}', [MasterDataController::class, 'deleteMember'])->name('master.members.destroy');
    });
});