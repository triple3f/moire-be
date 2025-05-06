<?php

use Illuminate\Support\Facades\Route;

Route::prefix('teacher')->group(function () {
    Route::get('/', function () {
        return response()->json(['message' => 'Teacher list']);
    });

    Route::post('/', function () {
        return response()->json(['message' => 'Create teacher']);
    });

    Route::get('/{id}', function ($id) {
        return response()->json(['message' => "Teacher detail for id $id"]);
    });

    Route::put('/{id}', function ($id) {
        return response()->json(['message' => "Update teacher with id $id"]);
    });

    Route::delete('/{id}', function ($id) {
        return response()->json(['message' => "Delete teacher with id $id"]);
    });
});