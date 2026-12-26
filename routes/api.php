<?php

use App\Http\Controllers\Api\V1\Admin\AdminOrderController;
use App\Http\Controllers\Api\V1\Admin\AdminPrescriptionController;
use App\Http\Controllers\Api\V1\Admin\AdminProductController;
use App\Http\Controllers\Api\V1\AppointmentController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PrescriptionController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public Auth (rate-limited against brute force)
    Route::middleware('throttle:10,1')->prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    });

    // Public Catalog
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{slug}', [ProductController::class, 'show']);
    Route::get('/lens-packages', [ProductController::class, 'lensPackages']);

    // Public Cart (supports guest sessions via cart.session middleware)
    Route::middleware('cart.session')->prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'show']);
        Route::post('/items', [CartController::class, 'addItem']);
        Route::patch('/items/{itemId}', [CartController::class, 'updateItem']);
        Route::delete('/items/{itemId}', [CartController::class, 'removeItem']);
        Route::post('/coupon', [CartController::class, 'applyCoupon'])->middleware('throttle:10,1');
    });

    // Public Engagement
    Route::get('/appointments/slots', [AppointmentController::class, 'slots']);
    Route::post('/appointments', [AppointmentController::class, 'store'])->middleware('throttle:10,1');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1');

    // Authenticated Customer Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        Route::apiResource('prescriptions', PrescriptionController::class)->only(['index', 'store', 'destroy']);

        Route::post('/orders', [OrderController::class, 'store'])->middleware('cart.session');
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{orderNumber}', [OrderController::class, 'show']);

        Route::post('/products/{slug}/reviews', [ReviewController::class, 'store']);
        Route::get('/wishlist', [WishlistController::class, 'index']);
        Route::post('/wishlist/{productId}', [WishlistController::class, 'toggle']);
    });

    // Admin Routes
    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
        Route::apiResource('products', AdminProductController::class)->except(['index', 'show']);
        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::patch('/orders/{orderNumber}/status', [AdminOrderController::class, 'updateStatus']);
        Route::patch('/prescriptions/{id}/verify', [AdminPrescriptionController::class, 'verify']);
    });
});
