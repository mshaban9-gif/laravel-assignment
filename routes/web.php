<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MealController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/Q', 'pages.Q')->name('Q');

Route::resource('meals', MealController::class)->only(['index', 'show']);

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});