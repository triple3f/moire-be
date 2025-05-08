<?php

use App\Http\Controllers\Config\MenuController;
use App\Http\Controllers\Config\ParamController;
use App\Http\Controllers\Config\UserController;
use App\Http\Controllers\Config\UserLevelController;
use Illuminate\Support\Facades\Route;

Route::prefix('settings')->group(function () {
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
    });

    Route::prefix('user-level')->group(function () {
        Route::get('/', [UserLevelController::class, 'index']);
        Route::post('/', [UserLevelController::class, 'store']);
        Route::get('/{id}', [UserLevelController::class, 'show']);
        Route::put('/{id}', [UserLevelController::class, 'update']);
        Route::delete('/{id}', [UserLevelController::class, 'destroy']);

        Route::put('/access/{id}', [UserLevelController::class, 'updateAccess']);
        Route::get('/access/{id}', [UserLevelController::class, 'showAccess']);
    });
});


Route::prefix('master')->group(function () {
    Route::prefix('menu')->group(function () {
        Route::get('/', [MenuController::class, 'index']);
        Route::put('/{id}', [MenuController::class, 'update']);
    });

    Route::prefix('param')->group(function () {
        Route::get('/', [ParamController::class, 'index']);
        Route::get('/{id}', [ParamController::class, 'show']);
        Route::put('/{id}', [ParamController::class, 'update']);
    });
    // Route::prefix('access')->group(function () {
    //     Route::get('/', [AccessController::class, 'index']);
    //     Route::post('/', [AccessController::class, 'store']);
    //     Route::get('/{id}', [AccessController::class, 'show']);
    //     Route::put('/{id}', [AccessController::class, 'update']);
    //     Route::delete('/{id}', [AccessController::class, 'destroy']);
    // });
});
