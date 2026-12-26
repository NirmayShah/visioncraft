<?php

use App\Http\Controllers\Web\AccountPageController;
use App\Http\Controllers\Web\CartPageController;
use App\Http\Controllers\Web\CheckoutPageController;
use App\Http\Controllers\Web\ContactPageController;
use App\Http\Controllers\Web\EyeExamPageController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductPageController;
use App\Http\Controllers\Web\StaticPageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| The 10 Eyeglasses Website Pages (Blade Frontend)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductPageController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductPageController::class, 'show'])->name('products.show');
Route::get('/cart', [CartPageController::class, 'index'])->name('cart.index');
Route::get('/checkout', [CheckoutPageController::class, 'index'])->name('checkout.index');
Route::get('/about', [StaticPageController::class, 'about'])->name('about');
Route::get('/contact', [ContactPageController::class, 'index'])->name('contact');
Route::get('/eye-exam', [EyeExamPageController::class, 'index'])->name('eye-exam');
Route::get('/faq', [StaticPageController::class, 'faq'])->name('faq');

// Auth pages: Login, Create Account, Forgot Password, Reset Password
Route::middleware('guest')->group(function () {
    Route::view('/login', 'pages.auth.login')->name('login');
    Route::view('/register', 'pages.auth.register')->name('register');
    Route::view('/forgot-password', 'pages.auth.forgot-password')->name('password.request');
    Route::get('/reset-password/{token}', fn (string $token) => view('pages.auth.reset-password', [
        'token' => $token,
        'email' => request('email', ''),
    ]))->name('password.reset');
});

Route::post('/logout', function (Request $request) {
    $request->user()?->tokens()->delete();
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountPageController::class, 'index'])->name('account.index');
    Route::get('/account/orders', [AccountPageController::class, 'orders'])->name('account.orders');
    Route::get('/account/prescriptions', [AccountPageController::class, 'prescriptions'])->name('account.prescriptions');
});
