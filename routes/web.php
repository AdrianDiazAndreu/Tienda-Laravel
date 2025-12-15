<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CheckoutController;

Route::get('/', function () {
    return view('landing');
})->name('landing');


Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    // demás rutas admin
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('profile');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/category/{slug}', [ProductController::class, 'category'])->name('products.category');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');


use App\Http\Controllers\CartController;

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');


Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('auth')->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('auth')->name('checkout.store');


use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;


Route::get('/payment/success/{order}', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/payment/cancel/{order}', [StripeController::class, 'cancel'])->name('stripe.cancel');

Route::post('/create-payment-intent', function (Request $request) {
    Stripe::setApiKey(config('services.stripe.secret'));

    // Precio total (ideal: enviar desde carrito)
    $amount = 2000; // 20.00 €

    $paymentIntent = PaymentIntent::create([
        'amount' => $amount,
        'currency' => 'eur',
    ]);

    return [
        'clientSecret' => $paymentIntent->client_secret
    ];
});





require __DIR__.'/auth.php';
