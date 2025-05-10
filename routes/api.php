<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Config\AuthenticationController;
use App\Http\Controllers\Config\DropdownController;
use App\Http\Controllers\EntryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/', function () {
    return response()->json(['message' => 'Hello, this is a sample API response!']);
});

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthenticationController::class, 'login']);
        Route::post('/register', [AuthenticationController::class, 'register']);
        Route::post('/forgot-password', [AuthenticationController::class, 'forgotPassword']);
        Route::post('/verify-otp', [AuthenticationController::class, 'verifyOtp']); 
        Route::post('/reset-password', [AuthenticationController::class, 'resetPassword']);
    });
    
    Route::prefix('dropdown-no-auth')->group(function () {
        Route::get('/province', [DropdownController::class, 'province']);
        Route::get('/city', [DropdownController::class, 'city']);
        Route::get('/district', [DropdownController::class, 'district']);
    });

    Route::post('/register', [EntryController::class, 'register']);

    // User routes, protected by auth:api (JWT) middleware
    Route::middleware('auth:jwt')->group(function () {
        require __DIR__ . '/api-group/entry.php';
        require __DIR__ . '/api-group/util.php';
        require __DIR__ . '/api-group/configuration.php';
    });
});
