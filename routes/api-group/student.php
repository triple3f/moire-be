<?php

use App\Http\Controllers\Learning\StudentController;
use Illuminate\Support\Facades\Route;

Route::prefix('student')->group(function () {
    Route::get('/', [StudentController::class, 'index']);         
    Route::post('/', [StudentController::class, 'store']);        
    Route::get('/{id}', [StudentController::class, 'show']);      
    Route::put('/{id}', [StudentController::class, 'update']);    
    Route::delete('/{id}', [StudentController::class, 'destroy']); 
});