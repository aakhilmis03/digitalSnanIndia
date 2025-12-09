<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminAuthController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',[App\Http\Controllers\FrontController::class,'index']);
Route::get('/booking',[App\Http\Controllers\FrontController::class,'booking']);
Route::post('/book/submit',[BookingController::class,'store'])->name('bookings.store');

Route::get('/payment',[App\Http\Controllers\FrontController::class,'payment']);

Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/bookings',[BookingController::class,'index'])->name('bookings.index');
        Route::get('/bookings/{booking}',[BookingController::class,'show'])->name('bookings.show');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});

Route::prefix('api')->group(function(){
    Route::get('/bookings',[BookingController::class,'apiIndex']);
    Route::get('/bookings/{booking}',[BookingController::class,'apiShow']);
    Route::post('/bookings',[BookingController::class,'apiStore']);
});

Route::get('/payment/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [App\Http\Controllers\PaymentController::class, 'cancel'])->name('payment.cancel');
Route::get('/payment/failed', [App\Http\Controllers\PaymentController::class, 'failed'])->name('payment.failed');

Route::get('/clear-cache', function() {
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    return "Cache cleared!";
});
Route::get('/sitemap.xml', function () {
    return response()->view('sitemap')->header('Content-Type', 'text/xml');
});

