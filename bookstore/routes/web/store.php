<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::controller(StoreController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/books', 'books')->name('books.index');
    Route::get('/books/{book:slug}', 'show')->name('books.show');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'sendContact')->name('contact.send');
});

Route::middleware(['auth', 'user'])->group(function (): void {
    Route::get('/dashboard', [StoreController::class, 'dashboard'])->name('dashboard');

    Route::controller(CartController::class)->group(function (): void {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/books/{book}/cart', 'store')->name('cart.store');
        Route::patch('/cart/{cartItem}', 'update')->name('cart.update');
        Route::delete('/cart/{cartItem}', 'destroy')->name('cart.destroy');
    });

    Route::controller(OrderController::class)->group(function (): void {
        Route::get('/checkout', 'checkout')->name('checkout.index');
        Route::post('/checkout', 'store')->name('checkout.store');
        Route::get('/orders', 'index')->name('orders.index');
    });
});
