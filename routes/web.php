<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RestaurantTableController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\CustomerMenuController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest / Root
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : app(LandingController::class)();
})->name('landing');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    abort(403, 'Unauthorized.');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Auth (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Profile (Breeze default)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('menu-items', MenuItemController::class)->except(['show'])->parameters(['menu-items' => 'menuItem']);
        Route::resource('tables', RestaurantTableController::class)->except(['show']);
        Route::get('tables/{table}/qr', [RestaurantTableController::class, 'qr'])->name('tables.qr');

        Route::resource('orders', OrderController::class)->only(['index', 'show', 'update']);
        Route::patch('orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::patch('orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
        Route::patch('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('pos', [PosController::class, 'store'])->name('pos.store');
    });

/*
|--------------------------------------------------------------------------
| Customer Self-Service (Guest)
|--------------------------------------------------------------------------
*/
Route::prefix('menu')
    ->name('menu.')
    ->group(function () {
        Route::get('{token}', [CustomerMenuController::class, 'show'])->name('show');
        Route::post('{token}/order', [CustomerMenuController::class, 'store'])->name('store');
        Route::post('{token}/history', [CustomerMenuController::class, 'history'])->name('history');
        Route::get('{token}/status/{order}', [CustomerMenuController::class, 'status'])->name('status');
        Route::get('{token}/receipt/{order}', [CustomerMenuController::class, 'receipt'])->name('receipt');
    });

/*
|--------------------------------------------------------------------------
| Midtrans Sandbox / Snap Callbacks
|--------------------------------------------------------------------------
*/
Route::prefix('midtrans')
    ->name('midtrans.')
    ->group(function () {
        Route::post('notification', [MidtransController::class, 'notification'])->name('notification');
        Route::get('finish', [MidtransController::class, 'finish'])->name('finish');
        Route::get('unfinish', [MidtransController::class, 'unfinish'])->name('unfinish');
        Route::get('error', [MidtransController::class, 'error'])->name('error');
    });
