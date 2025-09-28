<?php

use App\Http\Controllers\web\AboutController;
use App\Http\Controllers\web\AuthController;
use App\Http\Controllers\web\CartController;
use App\Http\Controllers\web\CheckoutController;
use App\Http\Controllers\web\ContactController;
use App\Http\Controllers\web\FaqController;
use App\Http\Controllers\web\HomeController;
use App\Http\Controllers\web\ProductsController;
use App\Http\Controllers\web\ServicesController;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'web', 'middleware' => 'SetLang'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('web.home');
    Route::get('shop', [ProductsController::class, 'index'])->name('web.shop');
    Route::get('product-details/{id}', [ProductsController::class, 'productDetails'])->name('web.productDetails');
    Route::get('services', [ServicesController::class, 'index'])->name('web.service');
    Route::get('faq', [FaqController::class, 'index'])->name('web.faq');
    Route::get('about', [AboutController::class, 'index'])->name('web.about');
    Route::get('contact', [ContactController::class, 'index'])->name('web.contact');
    Route::post('sendContact', [ContactController::class, 'sendRequest'])->name('web.sendContact');
    Route::get('register', [AuthController::class, 'register'])->name('web.register');
    Route::post('sendRegister', [AuthController::class, 'sendRegister'])->name('web.sendRegister');
    Route::get('login', action: [AuthController::class, 'login'])->name('web.login');
    Route::post('sendLogin', [AuthController::class, 'sendLogin'])->name('web.sendLogin');
    Route::get('phone-number',[AuthController::class,'phoneNumber'])->name('web.phone');
    Route::post('send-phone',[AuthController::class,'SendPhone'])->name('web.Sendphone');
    Route::get('change-password',[AuthController::class,'changePass'])->name('web.changePassword');
    Route::post('check-code',[AuthController::class,'sendCode'])->name('web.sendCode');
    Route::post('reset-passwird',[AuthController::class,'resetPassword'])->name("web.resetPassword");
    Route::get('/lang/{lang}', [HomeController::class, 'lang'])->name('lang');

    Route::group(['middleware' => 'auth'], function () {
        Route::get('logout', [AuthController::class, 'logout'])->name('web.logout');
        Route::get('profile', [AuthController::class, 'profile'])->name('web.profile');
        Route::get('profileUpdate', [AuthController::class, 'profileUpdate'])->name('web.profileUpdate');

        Route::post('cart/update/{productId}', [CartController::class, 'updateQuantity'])->name('web.cart.update');
        Route::get('add-cart/{id}', [ProductsController::class, 'addCart'])->name('web.addCart');
        Route::get('cart', [CartController::class, 'index'])->name('web.cart');

        Route::get('checkout', [CheckoutController::class, 'index'])->name('web.checkout');
        Route::post('checkout/send', [CheckoutController::class, 'store'])->name('web.checkoutSend');
        Route::get('checkout/success', [CheckoutController::class, 'success'])->name('web.checkout.success');
    });

    // 🟢 Webhook لازم يكون بره auth
    Route::post('checkout/webhook', [CheckoutController::class, 'webhook'])->name('web.checkout.webhook');
});
