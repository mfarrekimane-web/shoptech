<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\PaymentController;

Route::middleware(['auth'])->group(function () {
    Route::get('/stripe/checkout/{order}', [StripeController::class, 'checkout'])->name('stripe.checkout');
    Route::get('/stripe/success/{order}', [StripeController::class, 'success'])->name('stripe.success');
    Route::get('/stripe/cancel/{order}', [StripeController::class, 'cancel'])->name('stripe.cancel');
});
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// PRODUITS
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// PANIER
Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
Route::post('/cart/add/{product}', [ProductController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/clear', [ProductController::class, 'clearCart'])->name('cart.clear');
Route::patch('/cart/update/{id}', [ProductController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('cart.remove');

// CHECKOUT
Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('/checkout', [ProductController::class, 'placeOrder'])->name('checkout.store')->middleware('auth');
Route::get('/order/confirmation/{order}', [ProductController::class, 'confirmation'])->name('order.confirmation')->middleware('auth');

// WISHLIST
Route::middleware(['auth'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

// ADMIN
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::post('/stock/entree', [StockController::class, 'store'])->name('stock.store');
    Route::post('/stock/sortie', [StockController::class, 'sortie'])->name('stock.sortie');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/role', [UserController::class, 'toggleRole'])->name('users.toggleRole');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/stripe/checkout/{order}', [StripeController::class, 'checkout'])->name('stripe.checkout');
    Route::get('/stripe/success/{order}', [StripeController::class, 'success'])->name('stripe.success');
    Route::get('/stripe/cancel/{order}', [StripeController::class, 'cancel'])->name('stripe.cancel');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/mes-commandes', [OrderHistoryController::class, 'index'])->name('orders.history');
    Route::get('/mes-commandes/{order}', [OrderHistoryController::class, 'show'])->name('orders.client.show');

});
Route::post('/chatbot', [App\Http\Controllers\ChatbotController::class, 'chat'])->name('chatbot');
Route::middleware(['auth'])->group(function () {
    Route::post('/ai/generate-description', [AIController::class, 'generateDescription'])->name('ai.description');
});
Route::post('/ai/generate-from-image', [AIController::class, 'generateFromImage'])->name('ai.from-image')->middleware('auth');
Route::middleware(['auth'])->group(function () {
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
// Client
Route::middleware(['auth'])->group(function () {
    Route::post('/products/{product}/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
});

// Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::patch('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.status');
});
// Paramètres Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/suppliers', [SettingsController::class, 'storeSupplier'])->name('settings.suppliers.store');
    Route::delete('/settings/suppliers/{supplier}', [SettingsController::class, 'destroySupplier'])->name('settings.suppliers.destroy');
    Route::patch('/settings/suppliers/{supplier}', [SettingsController::class, 'updateSupplier'])->name('settings.suppliers.update');
    Route::patch('/settings/suppliers/{supplier}/status', [SettingsController::class, 'toggleStatus'])->name('settings.suppliers.status');
    Route::post('/settings/avatar', [SettingsController::class, 'uploadAvatar'])->name('settings.avatar');
    Route::post('/styling/suggest', [App\Http\Controllers\StylingController::class, 'suggest'])->name('styling.suggest');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

});
// STYLING IA
Route::post('/styling/suggest', [App\Http\Controllers\StylingController::class, 'suggest'])->name('styling.suggest');

// PANIER MULTIPLE
Route::post('/cart/add-multiple', [ProductController::class, 'addMultipleToCart'])->name('cart.add.multiple');
