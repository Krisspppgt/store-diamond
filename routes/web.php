<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountPurchaseController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JokiController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
// Alias Controller khusus Admin
use App\Http\Controllers\TopupController;
use App\Services\ApiGamesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/kalkulator', [CalculatorController::class, 'index'])->name('calculator.index');

/*
|--------------------------------------------------------------------------
| Dashboard User (Bawaan Breeze)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile (Bawaan Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Top-Up Diamond MLBB
|--------------------------------------------------------------------------
*/
Route::get('/topup', [TopupController::class, 'create'])->name('topup.create');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');

/*
|--------------------------------------------------------------------------
| Jasa Joki MLBB — WAJIB login
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/joki', [JokiController::class, 'create'])->name('joki.create');
    Route::post('/joki', [JokiController::class, 'store'])->name('joki.store');
});

/*
|--------------------------------------------------------------------------
| Jual-Beli Akun MLBB — WAJIB login
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/sell', [AccountController::class, 'create'])->name('accounts.create');
    Route::post('/accounts/sell', [AccountController::class, 'store'])->name('accounts.store');
    Route::get('/accounts/{gameAccount}/edit', [AccountController::class, 'edit'])->name('accounts.edit');
    Route::patch('/accounts/{gameAccount}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{gameAccount}', [AccountController::class, 'destroy'])->name('accounts.destroy');
    Route::post('/accounts/{gameAccount}/purchase', [AccountPurchaseController::class, 'store'])->name('accounts.purchase');
    Route::get('/accounts/{gameAccount}', [AccountController::class, 'show'])->name('accounts.show');
});

/*
|--------------------------------------------------------------------------
| Tracking & Pembayaran Order
|--------------------------------------------------------------------------
*/
Route::get('/order/{invoice_number}', [OrderController::class, 'show'])->name('order.show');
Route::get('/tracking', [OrderController::class, 'trackingForm'])->name('order.tracking.form');
Route::post('/tracking', [OrderController::class, 'track'])->name('order.tracking');

/*
|--------------------------------------------------------------------------
| Panel Admin — WAJIB login + WAJIB role admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/accounts', [AdminAccountController::class, 'index'])->name('accounts.index');
    Route::patch('/accounts/{gameAccount}/approve', [AdminAccountController::class, 'approve'])->name('accounts.approve');
    Route::patch('/accounts/{gameAccount}/reject', [AdminAccountController::class, 'reject'])->name('accounts.reject');
});

/*
|--------------------------------------------------------------------------
| Webhook Midtrans
|--------------------------------------------------------------------------
*/
Route::post('/webhook/midtrans', [MidtransWebhookController::class, 'handle'])
    ->name('webhook.midtrans');

Route::post('/topup/check-nickname', function (Request $request) {
    $request->validate([
        'game_user_id' => 'required|string',
        'game_zone_id' => 'required|string',
    ]);

    $result = (new ApiGamesService)->checkMlbbNickname(
        $request->game_user_id,
        $request->game_zone_id
    );

    return response()->json($result);
})->name('topup.check-nickname');
/*
|--------------------------------------------------------------------------
| Route Bawaan Breeze (login, register, dll)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
