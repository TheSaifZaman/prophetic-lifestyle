<?php

use Illuminate\Support\Facades\Route;
use App\Services\PropheticGuidanceService;

/*
|--------------------------------------------------------------------------
| Test API Routes
|--------------------------------------------------------------------------
|
| These routes are for testing the Prophetic Guidance Service.
| They should be disabled in production.
|
*/

Route::get('/test-guidance', function () {
    try {
        $service = new PropheticGuidanceService();
        $response = $service->getGuidance("What was Prophet Muhammad's (PBUH) morning routine?");
        
        return response()->json([
            'success' => true,
            'response' => $response
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('/test-daily-routine', function () {
    try {
        $service = new PropheticGuidanceService();
        $routine = $service->getDailyRoutine();
        
        return response()->json([
            'success' => true,
            'routine' => $routine
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});
