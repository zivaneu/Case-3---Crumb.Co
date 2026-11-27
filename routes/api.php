<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/tokens', [AuthTokenController::class, 'store'])
    ->middleware('throttle:10,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'message' => 'Data pengguna aktif.',
            'data' => $request->user(),
        ]);
    });

    Route::delete('/tokens', [AuthTokenController::class, 'destroy']);

    Route::apiResource('products', ProductController::class)->names('api.products');
});
