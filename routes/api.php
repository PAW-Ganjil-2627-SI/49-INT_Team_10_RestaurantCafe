<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeApiController;
use App\Http\Controllers\Api\AuthApiController;


// API Login
Route::post('/login', [AuthApiController::class, 'login'])
    ->middleware('throttle:5,1');

// Authenticated User API
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Employee API
Route::middleware('auth:sanctum')->group(function () {

    //Admin sama staff
    Route::get('/employees', [EmployeeApiController::class, 'index']);

    Route::get('/employees/{id}', [EmployeeApiController::class, 'show']);

    //Admin only
    Route::middleware('role:admin')->group(function () {

        Route::post('/employees', [EmployeeApiController::class, 'store']);

        Route::put('/employees/{id}', [EmployeeApiController::class, 'update']);

        Route::delete('/employees/{id}', [EmployeeApiController::class, 'destroy']);
    });

});