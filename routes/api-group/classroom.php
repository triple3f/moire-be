<?php

use App\Http\Controllers\Learning\CertificateController;
use App\Http\Controllers\Learning\ClassController;
use App\Http\Controllers\Learning\FeedController;
use App\Http\Controllers\Learning\LessonController;
use App\Http\Controllers\Learning\QuizController;
use Illuminate\Support\Facades\Route;

Route::prefix('certif')->group(function () {
    Route::get('/', [CertificateController::class, 'index']);         
    Route::post('/', [CertificateController::class, 'store']);        
    Route::get('/{id}', [CertificateController::class, 'show']);      
    Route::put('/{id}', [CertificateController::class, 'update']);    
    Route::delete('/{id}', [CertificateController::class, 'destroy']); 
});

Route::prefix('class')->group(function () {
    Route::get('/', [ClassController::class, 'index']);         
    Route::post('/', [ClassController::class, 'store']);        
    Route::get('/{id}', [ClassController::class, 'show']);      
    Route::put('/{id}', [ClassController::class, 'update']);    
    Route::delete('/{id}', [ClassController::class, 'destroy']); 
});

Route::prefix('feed')->group(function () {
    Route::get('/', [FeedController::class, 'index']);         
    Route::post('/', [FeedController::class, 'store']);        
    Route::get('/{id}', [FeedController::class, 'show']);      
    Route::put('/{id}', [FeedController::class, 'update']);    
    Route::delete('/{id}', [FeedController::class, 'destroy']); 
});

Route::prefix('quiz')->group(function () {
    Route::get('/', [QuizController::class, 'index']);         
    Route::post('/', [QuizController::class, 'store']);        
    Route::get('/{id}', [QuizController::class, 'show']);      
    Route::put('/{id}', [QuizController::class, 'update']);    
    Route::delete('/{id}', [QuizController::class, 'destroy']); 
});

Route::prefix('lesson')->group(function () {
    Route::get('/', [LessonController::class, 'index']);         
    Route::post('/', [LessonController::class, 'store']);        
    Route::get('/{id}', [LessonController::class, 'show']);      
    Route::put('/{id}', [LessonController::class, 'update']);    
    Route::delete('/{id}', [LessonController::class, 'destroy']); 
});