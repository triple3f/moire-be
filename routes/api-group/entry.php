<?php

use App\Http\Controllers\EntryController;
use Illuminate\Support\Facades\Route;

Route::prefix('entry')->group(function () {
    Route::get('/', [EntryController::class, 'index']);
    Route::post('/', [EntryController::class, 'store']);
    Route::get('/{id}', [EntryController::class, 'show']);
    Route::put('/{id}', [EntryController::class, 'update']);
    Route::delete('/{id}', [EntryController::class, 'destroy']);
});