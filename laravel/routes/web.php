<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LocationTypeController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/menu', [ProductController::class, 'index']);
Route::get('/menu/{product:slug}', [ProductController::class, 'show']);
Route::get('/faqs', [FAQController::class, 'index']);
Route::get('/location', [LocationController::class, 'index']);

Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    Route::post('/locations', [LocationController::class, 'store']);
    Route::put('/locations/{location}', [LocationController::class, 'update']);
    Route::delete('/locations/{location}', [LocationController::class, 'destroy']);

    Route::post('/location-types', [LocationTypeController::class, 'store']);
    Route::put('/location-types/{locationType}', [LocationTypeController::class, 'update']);
    Route::delete('/location-types/{locationType}', [LocationTypeController::class, 'destroy']);

    Route::post('/faqs', [FAQController::class, 'store']);
    Route::put('/faqs/{faq}', [FAQController::class, 'update']);
    Route::delete('/faqs/{faq}', [FAQController::class, 'destroy']);
});
