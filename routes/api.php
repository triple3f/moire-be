<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'Hello World']);
});

Route::prefix('v1')->group(function () {
    require __DIR__ . '/api-group/auth.php';
    require __DIR__ . '/api-group/landing-page.php';
    Route::middleware('auth:jwt')->group(function () {
        require __DIR__ . '/api-group/entry.php';
        require __DIR__ . '/api-group/util.php';
        require __DIR__ . '/api-group/configuration.php';
        require __DIR__ . '/api-group/content.php';
    });
});
