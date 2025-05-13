<?php

use App\Http\Controllers\Config\AuthenticationController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthenticationController::class, 'login']);
    Route::post('/register', [AuthenticationController::class, 'register']);
    Route::post('/forgot-password', [AuthenticationController::class, 'forgotPassword']);
    Route::post('/verify-otp', [AuthenticationController::class, 'verifyOtp']); 
    Route::post('/reset-password', [AuthenticationController::class, 'resetPassword']);
});
