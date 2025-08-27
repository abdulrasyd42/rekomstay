<?php

use App\Http\Controllers\DataHotelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelRecommendationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Auth\LoginController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/data-hotel', [DataHotelController::class, 'index'])->name('data-hotel.index');

    Route::get('/data-hotel/detail/{hotel}', [DataHotelController::class, 'show'])->name('data-hotel.show');

    Route::get('/data-hotel/tambah', [DataHotelController::class, 'create'])->name('data-hotel.create');

    Route::post('/data-hotel', [DataHotelController::class, 'store'])->name('data-hotel.store');

    Route::get('/data-hotel/edit/{hotel}', [DataHotelController::class, 'edit'])->name('data-hotel.edit');

    Route::put('/data-hotel/update/{hotel}', [DataHotelController::class, 'update'])->name('data-hotel.update');

    Route::delete('/data-hotel/delete/{hotel}', [DataHotelController::class, 'destroy'])->name('data-hotel.destroy');

    Route::get('/hotel', [HotelRecommendationController::class, 'index'])->name('hotel.index');

    Route::post('/hotel/rekomendasi', [HotelRecommendationController::class, 'recommend'])->name('hotel.recommend');

    Route::get('/hotel/detail/{hotel}', [HotelRecommendationController::class, 'show'])->name('hotel.show');

    Route::post('/hotel/{hotel}', [HotelRecommendationController::class, 'rate'])->name('rate-hotel');

    Route::get('/kontak', function () {
        return view('contents.kontak');
    })->name('kontak');

    Route::get('/tentangkami', function () {
        return view('contents.tentangkami');
    })->name('tentangkami');
});

Route::get('/login', function () {
    return view('contents.login');
})->name('login');

Route::post('/login', [UserController::class, 'login'])->name('login.store');

Route::get('/register', function () {
    return view('contents.daftar');
})->name('register');

Route::post('/register', [UserController::class, 'register'])->name('register.store');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// login
// Route::get('auth/google', [LoginController::class, 'redirectToGoogle'])->name('auth.google');
// Route::get('auth/google/callback', [LoginController::class, 'handleGoogleCallback']);
