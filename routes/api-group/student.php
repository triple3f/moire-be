<?php

use Illuminate\Support\Facades\Route;

Route::prefix('student')->group(function () {
    Route::get('/', function () {
        return response()->json(['message' => 'Student list']);
    });

    Route::post('/', function () {
        return response()->json(['message' => 'Create student']);
    });

    Route::get('/{id}', function ($id) {
        return response()->json(['message' => "Student detail for id $id"]);
    });

    Route::put('/{id}', function ($id) {
        return response()->json(['message' => "Update student with id $id"]);
    });

    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => "Delete student with id $id"]);
    });
});