<?php

use App\Http\Controllers\Learning\CertificateController;
use App\Http\Controllers\Learning\ClassController;
use App\Http\Controllers\Learning\TopicController;
use App\Http\Controllers\Learning\FeedController;
use App\Http\Controllers\Learning\LessonController;
use App\Http\Controllers\Learning\QuizController;
use App\Http\Controllers\Learning\AssignmentController;
use App\Http\Controllers\Learning\AnnouncementController;
use App\Http\Controllers\Learning\StudentPerformanceController;
use Illuminate\Support\Facades\Route;


Route::prefix('class')->group(function () {
    Route::get('/', [ClassController::class, 'index']);         
    Route::post('/', [ClassController::class, 'store']);        
    Route::get('/{id}', [ClassController::class, 'show']);      
    Route::put('/{id}', [ClassController::class, 'update']);    
    Route::delete('/{id}', [ClassController::class, 'destroy']); 
});

Route::prefix('topic')->group(function () {
    Route::get('/', [TopicController::class, 'index']);         
    Route::post('/', [TopicController::class, 'store']);        
    Route::get('/{id}', [TopicController::class, 'show']);      
    Route::put('/{id}', [TopicController::class, 'update']);    
    Route::delete('/{id}', [TopicController::class, 'destroy']); 
});

Route::prefix('lesson')->group(function () {
    Route::get('/', [LessonController::class, 'index']);         
    Route::post('/', [LessonController::class, 'store']);        
    Route::get('/{id}', [LessonController::class, 'show']);      
    Route::put('/{id}', [LessonController::class, 'update']);    
    Route::delete('/{id}', [LessonController::class, 'destroy']); 
});

// Route::prefix('feed')->group(function () {
//     Route::get('/', [FeedController::class, 'index']);         
//     Route::post('/', [FeedController::class, 'store']);        
//     Route::get('/{id}', [FeedController::class, 'show']);      
//     Route::put('/{id}', [FeedController::class, 'update']);    
//     Route::delete('/{id}', [FeedController::class, 'destroy']); 
// });

Route::prefix('certif')->group(function () {
    Route::get('/', [CertificateController::class, 'index']);         
    Route::post('/', [CertificateController::class, 'store']);        
    Route::get('/{id}', [CertificateController::class, 'show']);      
    Route::put('/{id}', [CertificateController::class, 'update']);    
    Route::delete('/{id}', [CertificateController::class, 'destroy']); 
});

Route::prefix('quiz')->group(function () {
    Route::get('/', [QuizController::class, 'index']);         
    Route::post('/', [QuizController::class, 'store']);        
    Route::get('/{id}', [QuizController::class, 'show']);      
    Route::put('/{id}', [QuizController::class, 'update']);    
    Route::delete('/{id}', [QuizController::class, 'destroy']); 
});

Route::prefix('assignment')->group(function () {
    Route::get('/', [AssignmentController::class, 'index']);         
    Route::post('/', [AssignmentController::class, 'store']);        
    Route::get('/{id}', [AssignmentController::class, 'show']);      
    Route::put('/{id}', [AssignmentController::class, 'update']);    
    Route::delete('/{id}', [AssignmentController::class, 'destroy']); 
});

Route::prefix('announcement')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index']);         
    Route::post('/', [AnnouncementController::class, 'store']);        
    Route::get('/{id}', [AnnouncementController::class, 'show']);      
    Route::put('/{id}', [AnnouncementController::class, 'update']);    
    Route::delete('/{id}', [AnnouncementController::class, 'destroy']); 
});

Route::prefix('performance')->group(function () {
    Route::get('/', [StudentPerformanceController::class, 'index']);         
    Route::post('/', [StudentPerformanceController::class, 'store']);        
    Route::get('/{id}', [StudentPerformanceController::class, 'show']);      
    Route::put('/{id}', [StudentPerformanceController::class, 'update']);    
    Route::delete('/{id}', [StudentPerformanceController::class, 'destroy']); 
});