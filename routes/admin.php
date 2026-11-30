<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'))->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::name('admin.')->group(function () {
        Route::resource('countries', CountryController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('films', FilmController::class)->except(['show']);
        Route::resource('films.categories', CategoryFilmController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        Route::resource('users', UserController::class)->only(['index', 'destroy']);
        Route::post('users/{user}/restore', [UserController::class, 'restore'])
            ->withTrashed()
            ->name('users.restore');

        Route::resource('reviews', ReviewFilmController::class)->only(['index', 'destroy']);
        Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])
            ->name('reviews.approved');

        Route::resource('ratings', RatingFilmController::class)->only(['index', 'destroy']);
    });
});