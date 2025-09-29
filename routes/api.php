<?php

use Illuminate\Support\Facades\Route;
use App\Services\PropheticGuidanceService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/test', function () {
    return response()->json(['message' => 'Prophetic Lifestyle API is working!']);
});

Route::middleware('api')->group(function () {
    Route::post('/ask', [\App\Http\Controllers\PropheticGuidanceController::class, 'ask']);
    Route::get('/daily-routine', [\App\Http\Controllers\PropheticGuidanceController::class, 'dailyRoutine']);
});
