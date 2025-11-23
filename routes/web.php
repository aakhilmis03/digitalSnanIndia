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
