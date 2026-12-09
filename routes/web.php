<?php

/*
|--------------------------------------------------------------------------
| Kitchen List - routes/web.php
|--------------------------------------------------------------------------
| ATURAN ANTI-KONFLIK:
|  - Edit HANYA blok milikmu (dibatasi banner "=== NAMA ===").
|  - Jangan memindahkan / memformat ulang blok orang lain, jangan ubah `use`.
|  - Menambah route baru = tambahkan di DALAM blokmu saja.
|  - Nama route bersama jangan diganti (lihat AGENTS.md bagian 5.3).
*/

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Recipe;
use App\Http\Controllers\Shop;
use App\Models\User;
use Illuminate\Support\Facades\Route;


// =====================================================================
// === FARHAN === Beranda, katalog, detail resep, tutorial masak
// =====================================================================
Route::get('/', [Recipe\HomeController::class, 'index'])->name('home');
Route::get('/resep', [Recipe\RecipeController::class, 'index'])->name('recipes.index');
Route::get('/resep/{recipe:slug}', [Recipe\RecipeController::class, 'show'])->name('recipes.show');
Route::get('/resep/{recipe:slug}/masak', [Recipe\RecipeController::class, 'cook'])->name('recipes.cook');
// === END FARHAN ===


// =====================================================================
// === ILYAS === Keranjang, checkout, riwayat pesanan, maintenance
// =====================================================================
Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [Shop\CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/dari-resep', [Shop\CartController::class, 'fromRecipe'])->name('cart.from-recipe');
    Route::patch('/keranjang/{cart}', [Shop\CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cart}', [Shop\CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [Shop\CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [Shop\CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order:order_code}/pembayaran', [Shop\CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/{order:order_code}/simulasi-pembayaran', [Shop\CheckoutController::class, 'simulatePayment'])->name('checkout.simulate-payment');

    Route::get('/pesanan', [Shop\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:order_code}', [Shop\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order:order_code}/cancel', [Shop\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/pesanan/{order:order_code}/complete', [Shop\OrderController::class, 'complete'])->name('orders.complete');
});

// Route darurat bertoken (tanpa SSH). Token = MAINTENANCE_TOKEN di .env
Route::get('/_sys/{action}/{token}', [Shop\MaintenanceController::class, 'run'])
    ->where('action', 'config-clear|view-clear|cache-clear|route-clear|optimize-clear|migrate|seed-content|seed-admin')
    ->middleware('throttle:10,1')
    ->name('sys.maintenance');

// Masuk cepat HANYA di lokal, supaya tim bisa kerja sebelum login Nopal jadi.
if (app()->environment('local')) {
    Route::get('/dev/login/{user}', function (User $user) {
        auth()->login($user);

        return redirect()->route('home');
    })->name('dev.login');
}
// === END ILYAS ===


// =====================================================================
// === JIRO === Dashboard admin (bahan, resep, pesanan masuk)
// =====================================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    Route::patch('/ingredients/{ingredient}/stock', [Admin\IngredientController::class, 'updateStock'])->name('ingredients.stock');
    Route::resource('ingredients', Admin\IngredientController::class)->except('show');
    Route::resource('recipes', Admin\RecipeController::class)->except('show');

    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/pesanan/{order}', [Admin\OrderController::class, 'destroy'])->name('orders.destroy');
});
// === END JIRO ===


// =====================================================================
// === NOPAL === Login, register, logout, profil/alamat
// =====================================================================
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [Auth\LoginController::class, 'show'])->name('login');
    Route::post('/masuk', [Auth\LoginController::class, 'store'])->name('login.store');
    Route::get('/auth/google', [Auth\LoginController::class, 'redirectToGoogle'])->name('login.google');
    Route::get('/auth/google/callback', [Auth\LoginController::class, 'handleGoogleCallback'])->name('login.google.callback');
    Route::get('/daftar', [Auth\RegisterController::class, 'show'])->name('register');
    Route::post('/daftar', [Auth\RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [Auth\LoginController::class, 'destroy'])->name('logout');
    Route::get('/profil', [Auth\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [Auth\ProfileController::class, 'update'])->name('profile.update');
});
// === END NOPAL ===
