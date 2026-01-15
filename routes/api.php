<?php

use App\Http\Controllers\GenerateMarketTickReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is running',
    ]);
})->name('health');

Route::post('/generate-report', GenerateMarketTickReportController::class);
