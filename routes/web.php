<?php

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Site\AuthController;
use App\Http\Controllers\Site\CartController;
use App\Http\Controllers\Site\CheckoutController;
use App\Http\Controllers\Site\HomeContorller;
use App\Http\Controllers\Site\ProductContorller;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register.show');
route::post('/register', [AuthController::class, 'register'])->name('register');


route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.show');
route::post('/login', [AuthController::class, 'login'])->name('login');

route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', [HomeContorller::class, 'index'])->name('home');

Route::prefix('products')->group(function () {
    Route::get('/', [ProductContorller::class, 'index'])->name('products');
    Route::get('/{product:slug}', [ProductContorller::class, 'show'])->name('product.show');
});

Route::prefix('cart')->group(function () {

    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::patch('/{product}/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/{product}', [CartController::class, 'remove'])->name('cart.remove');
});

Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('auth')->name('checkout');
Route::post('/checkout/store', [CheckoutController::class, 'store'])->middleware('auth')->name('checkout.store');


Route::middleware('auth')->group(function () {

    Route::get('/about', function () {
        return view('site.about');
    })->name('about')->middleware('auth');
    Route::get('/contact', function () {
        return view('site.contact');
    })->name('contact');
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::view('/', 'admin.layout.app');
    Route::resource('/products', ProductController::class)->names('admin.products');
    Route::patch('products/{product}/toggle', [ProductController::class, 'toggle'])->name('admin.product.toggle');

    Route::get('orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');
});


Route::get('/payment', [CheckoutController::class, 'index'])->name('payment.form');
Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('payment.checkout');
Route::get('/payment/success', [CheckoutController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [CheckoutController::class, 'cancel'])->name('payment.cancel');
Route::post('/payment/webhook', [WebhookController::class, 'webhook'])->name('payment.webhook');
