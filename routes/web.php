<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Models\Cart;
use App\Models\Course;
use Illuminate\Support\Facades\Route;

#----------------------------------------------------------HOME
Route::get('/', function () {
    $courses = Course::get();
    return view('home', get_defined_vars());
})->name('home');

#----------------------------------------------------------COURSES
Route::controller(CourseController::class)->group(function () {
    Route::get('/courses/{course:slug}', 'show')->name('courses.show');
});

#----------------------------------------------------------CART MANAGEMENT
Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart.index');
    Route::get('/addtocart/{course:slug}', 'addToCart')->name('addtocart');
    Route::get('/removefromcart/{course:slug}', 'removeFromCart')->name('removefromcart');
});

#----------------------------------------------------------CHECKOUT
Route::controller(CheckoutController::class)->middleware('auth')->group(function () {
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::get('/checkout/enableCoupons', 'enableCoupons')->name('checkout.enableCoupons');
    Route::get('/checkout/nonStripeProducts', 'nonStripeProducts')->name('checkout.nonStripeProducts');
    Route::get('/checkout/lineItems', 'lineItems')->name('checkout.lineItems');
    Route::get('/checkout/success', 'success')->name('checkout.success');
    Route::get('/checkout/cancel', 'cancel')->name('checkout.cancel');
});
Route::get('/checkout/guest', [CheckoutController::class, 'guest'])->name('checkout.guest');

#----------------------------------------------------------DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
