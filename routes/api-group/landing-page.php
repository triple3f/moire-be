<?php

use App\Http\Controllers\Config\DropdownController;
use App\Http\Controllers\Content\OperationalController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [EntryController::class, 'register']);

Route::prefix('dropdown-no-auth')->group(function () {
    Route::get('/province', [DropdownController::class, 'province']);
    Route::get('/city', [DropdownController::class, 'city']);
    Route::get('/district', [DropdownController::class, 'district']);
});

Route::get('/landing-page', [LandingController::class, 'index']);

Route::get('/lp-testimoni', [LandingController::class, 'testimoni']);
Route::get('/lp-service', [LandingController::class, 'service']);
Route::get('/lp-offer', [LandingController::class, 'offer']);
Route::get('/lp-porto', [LandingController::class, 'porto']);
Route::get('/lp-faq', [LandingController::class, 'faq']);
Route::get('/lp-info', [LandingController::class, 'info']);
// 
Route::get('/lp-operational', [OperationalController::class, 'index']);
