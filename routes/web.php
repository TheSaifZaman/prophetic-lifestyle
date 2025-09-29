<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropheticGuidanceController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Main Routes
Route::get('/', [PropheticGuidanceController::class, 'index'])->name('home');

// Guidance Routes
Route::middleware(['web'])->group(function () {
    Route::post('/ask', [PropheticGuidanceController::class, 'ask'])
        ->name('ask');
        
    Route::get('/daily-routine', [PropheticGuidanceController::class, 'dailyRoutine'])
        ->name('daily.routine');
    
    // Contact Form Route
    Route::post('/contact', [ContactController::class, 'submit'])
        ->name('contact.submit');
});

// API Routes (for AJAX requests)
Route::prefix('api')->middleware(['api', 'throttle:60,1'])->group(function () {
    Route::post('/ask', [PropheticGuidanceController::class, 'ask']);
    Route::get('/daily-routine', [PropheticGuidanceController::class, 'dailyRoutine']);
});
