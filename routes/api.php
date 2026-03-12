<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\HospitalApiController;
use App\Http\Controllers\Api\DoctorApiController;
use App\Http\Controllers\Api\PostApiController;
use App\Http\Controllers\Api\ConsultationApiController;
use App\Http\Controllers\Api\OrderApiController;

Route::get('/hospitals', [HospitalApiController::class, 'index']);
Route::get('/hospitals/{hospital}', [HospitalApiController::class, 'show']);

Route::get('/doctors', [DoctorApiController::class, 'index']);
Route::get('/doctors/{doctor}', [DoctorApiController::class, 'show']);

Route::get('/posts', [PostApiController::class, 'index']);
Route::get('/posts/{post}', [PostApiController::class, 'show']);
Route::get('/categories', [PostApiController::class, 'categories']);

Route::post('/consultations', [ConsultationApiController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function (Request $request) {
        return response()->json($request->user());
    });
    
    Route::post('/orders', [OrderApiController::class, 'store']);
    Route::get('/my-orders', [OrderApiController::class, 'myOrders']);
});

// For testing without auth (temporary)
Route::post('/orders-test', [OrderApiController::class, 'store']);

