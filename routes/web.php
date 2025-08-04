<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // POS Routes
    Route::prefix('pos')->group(function () {
        Route::get('/', [POSController::class, 'index'])->name('pos.index');
        Route::get('/search', [POSController::class, 'searchProduct'])->name('pos.search');
        Route::post('/process-sale', [POSController::class, 'processSale'])->name('pos.process-sale');
        Route::get('/receipt/{sale}', [POSController::class, 'printReceipt'])->name('pos.receipt');
    });

    // Cash Register Routes
    Route::prefix('cash-register')->name('cash-register.')->group(function () {
        Route::get('/', [CashRegisterController::class, 'index'])->name('index');
        Route::get('/open', [CashRegisterController::class, 'showOpenForm'])->name('open');
        Route::post('/open', [CashRegisterController::class, 'open'])->name('store');
        Route::get('/{cashRegister}/close', [CashRegisterController::class, 'showCloseForm'])->name('close');
        Route::post('/{cashRegister}/close', [CashRegisterController::class, 'close'])->name('close.store');
        Route::get('/{cashRegister}', [CashRegisterController::class, 'show'])->name('show');
    });

    // Product Management Routes
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('products.adjust-stock');

    // Category Management Routes
    Route::resource('categories', CategoryController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
