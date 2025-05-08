<?php

use App\Http\Controllers\Learning\InstructorController;
use Illuminate\Support\Facades\Route;

Route::prefix('instructor')->group(function () {
    Route::get('/', [InstructorController::class, 'index']);
    Route::post('/', [InstructorController::class, 'store']);
    Route::get('/{id}', [InstructorController::class, 'show']);
    Route::put('/{id}', [InstructorController::class, 'update']);
    Route::delete('/{id}', [InstructorController::class, 'destroy']);
});
