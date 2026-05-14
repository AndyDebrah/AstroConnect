<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Public routes ───────────────────────────────────────────────────────────

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/signup',  [AuthController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [AuthController::class, 'signup']);

    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

// ─── Authenticated user routes ────────────────────────────────────────────────

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard',      [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/subscriptions',  [UserController::class, 'subscriptions'])->name('user.subscriptions');
    Route::get('/history',        [UserController::class, 'history'])->name('user.history');

    Route::post('/purchase/{package}',          [PurchaseController::class, 'initiate'])->name('purchase.initiate');
    Route::get('/purchase/{purchase}/confirm',  [PurchaseController::class, 'confirm'])->name('purchase.confirm');
    Route::post('/purchase/{purchase}/pay',     [PurchaseController::class, 'pay'])->name('purchase.pay');
    Route::post('/purchase/{purchase}/cancel',  [PurchaseController::class, 'cancel'])->name('purchase.cancel');
});

// Payment gateway callback (no auth — gateway calls this directly)
Route::get('/payment/callback', [PurchaseController::class, 'callback'])->name('payment.callback');

// ─── Admin routes ─────────────────────────────────────────────────────────────

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Package management
    Route::get('/packages',              [PackageController::class, 'index'])->name('packages.index');
    Route::get('/packages/create',       [PackageController::class, 'create'])->name('packages.create');
    Route::post('/packages',             [PackageController::class, 'store'])->name('packages.store');
    Route::get('/packages/{package}/edit',    [PackageController::class, 'edit'])->name('packages.edit');
    Route::put('/packages/{package}',         [PackageController::class, 'update'])->name('packages.update');
    Route::delete('/packages/{package}',      [PackageController::class, 'destroy'])->name('packages.destroy');
    Route::post('/packages/{package}/toggle', [PackageController::class, 'toggleActive'])->name('packages.toggle');

    // Sales
    Route::get('/sales',        [AdminController::class, 'sales'])->name('sales');
    Route::get('/sales/export', [AdminController::class, 'exportSales'])->name('sales.export');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});
