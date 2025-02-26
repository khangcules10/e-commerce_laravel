<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StarterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Product;
use App\Models\Starter;
use Illuminate\Support\Facades\Route;

//register
Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/register', [UserController::class, 'postRegister']);

//login
Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login', [UserController::class, 'postLogin']);

//forgot password
Route::get('/forgot_password', [UserController::class, 'forgotPassword'])->name('forgot_password');
Route::post('/forgot_password', [UserController::class, 'check_forgot_password']);

//reset password
Route::get('/reset_password/{token}', [UserController::class, 'resetPassword'])->name('reset_password');
Route::post('/reset_password/{token}', [UserController::class, 'check_reset_password']);


//update profile & change pass
Route::group(['middleware' => 'auth'], function() {
    Route::get('/profile', [UserController::class, 'profile'])->name('account.profile');
    Route::post('/profile', [UserController::class, 'check_profile']);

    Route::get('/change-password', [UserController::class, 'change_password'])->name('account.change_password');
    Route::post('/change-password', [UserController::class, 'check_change_password']);

});


//home
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/category/{cat}', [HomeController::class, 'category'])->name('home_category');
Route::get('/product/{product}', [HomeController::class, 'product'])->name('home_product');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::post('/send-contact', [HomeController::class, 'sendContact'])->name('send.contact');

//admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::group(['prefix' => 'admin'], function() {
    //category
    Route::resource('category', CategoryController::class);
    //product
    Route::resource('product', ProductController::class);
    //route for delete image  
    Route::get('product-delete-image/{image}', [ProductController::class, 'destroyImage'])->name('product.destroyImage');
    //order
    Route::get('/order', [OrderController::class, 'index'])->name('order.index');
    Route::get('/order/detail/{order}', [OrderController::class, 'show'])->name('order.show');
    Route::get('/order/update-status/{order}', [OrderController::class, 'update'])->name('order.update');
    //manage user
    Route::get('/manage-user', [AdminController::class, 'manage_user'])->name('manage-user.index');
    Route::post('/lock_account/{id}', [AdminController::class, 'lock_account'])->name('lock_account');
    Route::get('/email_page', [AdminController::class, 'email_page'])->name('email_page');
    Route::post('/email_page', [AdminController::class, 'send_email_notify']);
    //manage front-end
    Route::resource('starter', StarterController::class);
    Route::get('/starter/toggle-status/{id}', [StarterController::class, 'toggleStatus'])->name('starter.toggle-status');

});

//cart
Route::group(['prefix' => 'cart', 'middleware' =>'auth'], function() {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::get('/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/delete/{product}', [CartController::class, 'delete'])->name('cart.delete');
    Route::get('/update/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/clear', [CartController::class, 'clear'])->name('cart.clear');

});

Route::post('/vnpay_payment', [PaymentController::class, 'vnpay_payment'])->name('payment');
Route::get('/payment/vnpay_return', [PaymentController::class, 'vnpay_return'])->name('payment.vnpay_return');

//order
Route::group(['prefix' => 'order', 'middleware' =>'auth'], function() {
    Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('order.checkout');
    Route::post('/checkout', [CheckoutController::class, 'post_checkout']);
    Route::get('/history', [CheckoutController::class, 'history'])->name('order.history');
    Route::get('/detail/{order}', [CheckoutController::class, 'detail'])->name('order.detail');
    Route::get('/verify/{token}', [CheckoutController::class, 'verify'])->name('order.verify');
    Route::get('/cancel/{id}', [CheckoutController::class, 'cancel'])->name('order.cancel');
});

