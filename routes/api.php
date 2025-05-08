<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Config\AuthenticationController;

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
    // User routes, protected by auth:api (JWT) middleware
    Route::middleware('auth:jwt')->group(function () {
        require __DIR__ . '/api-group/util.php';
        require __DIR__ . '/api-group/configuration.php';
        require __DIR__ . '/api-group/classroom.php';
        require __DIR__ . '/api-group/student.php';
        require __DIR__ . '/api-group/instructor.php';
    });
});
