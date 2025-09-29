<?php

use Illuminate\Support\Facades\Route;
use App\Services\PropheticGuidanceService;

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
