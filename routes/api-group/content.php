<?php

use App\Http\Controllers\Content\FaqController;
use App\Http\Controllers\Content\InfoController;
use App\Http\Controllers\Content\OfferController;
use App\Http\Controllers\Content\OperationalController;
use App\Http\Controllers\Content\PortoController;
use App\Http\Controllers\Content\ServiceController;
use App\Http\Controllers\Content\TestimoniController;
use Illuminate\Support\Facades\Route;

// udah
Route::prefix('testimoni')->group(function () {
    Route::get('/', [TestimoniController::class, 'index']);
    Route::post('/', [TestimoniController::class, 'store']);
    Route::get('/{id}', [TestimoniController::class, 'show']);
    Route::put('/{id}', [TestimoniController::class, 'update']);
    Route::delete('/{id}', [TestimoniController::class, 'destroy']);
});

// udah
Route::prefix('service')->group(function () {
    Route::get('/', [ServiceController::class, 'index']);
    Route::post('/', [ServiceController::class, 'store']);
    Route::get('/{id}', [ServiceController::class, 'show']);
    Route::put('/{id}', [ServiceController::class, 'update']);
    Route::delete('/{id}', [ServiceController::class, 'destroy']);
});

// udah`
Route::prefix('offer')->group(function () {
    Route::get('/', [OfferController::class, 'index']);
    Route::post('/', [OfferController::class, 'store']);
    Route::get('/{id}', [OfferController::class, 'show']);
    Route::put('/{id}', [OfferController::class, 'update']);
    Route::delete('/{id}', [OfferController::class, 'destroy']);
});

Route::prefix('operational')->group(function () {
    Route::get('/', [OperationalController::class, 'index']);
    Route::post('/', [OperationalController::class, 'store']);
    Route::get('/{id}', [OperationalController::class, 'show']);
    Route::put('/{id}', [OperationalController::class, 'update']);
    Route::delete('/{id}', [OperationalController::class, 'destroy']);
});

// udah
Route::prefix('porto')->group(function () {
    Route::get('/', [PortoController::class, 'index']);
    Route::post('/', [PortoController::class, 'store']);
    Route::get('/{id}', [PortoController::class, 'show']);
    Route::put('/{id}', [PortoController::class, 'update']);
    Route::delete('/{id}', [PortoController::class, 'destroy']);
});

// udah
Route::prefix('faq')->group(function () {
    Route::get('/', [FaqController::class, 'index']);
    Route::post('/', [FaqController::class, 'store']);
    Route::get('/{id}', [FaqController::class, 'show']);
    Route::put('/{id}', [FaqController::class, 'update']);
    Route::delete('/{id}', [FaqController::class, 'destroy']);
});

Route::prefix('info')->group(function () {
    Route::get('/', [InfoController::class, 'index']);
    Route::post('/', [InfoController::class, 'store']);
    Route::get('/{id}', [InfoController::class, 'show']);
    Route::put('/{id}', [InfoController::class, 'update']);
    Route::delete('/{id}', [InfoController::class, 'destroy']);
});
