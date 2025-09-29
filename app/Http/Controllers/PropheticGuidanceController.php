<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PropheticGuidanceService;
use Illuminate\Support\Facades\Log;

class PropheticGuidanceController extends Controller
{
    protected $guidanceService;

    public function __construct(PropheticGuidanceService $guidanceService)
    {
        $this->guidanceService = $guidanceService;
    }

    public function index()
    {
        return view('guidance.index');
    }

    public function ask(Request $request)
    {
        try {
            // For API requests
            if ($request->wantsJson() || $request->ajax()) {
                $request->validate([
                    'question' => 'required|string|max:1000',
                ]);

                $response = $this->guidanceService->getGuidance($request->question);
                
                return response()->json([
                    'success' => true,
                    'response' => $response
                ]);
            }
            
            // For regular form submission
            $request->validate([
                'question' => 'required|string|max:1000',
            ]);

            $response = $this->guidanceService->getGuidance($request->question);
            
            return view('guidance.response', [
                'question' => $request->question,
                'response' => $response
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in ask method: ' . $e->getMessage());
            
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'An error occurred while processing your request.',
                    'message' => $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'An error occurred while processing your request.']);
        }
    }

    public function dailyRoutine(Request $request)
    {
        try {
            $routine = $this->guidanceService->getDailyRoutine();
            
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'routine' => $routine
                ]);
            }
            
            return view('guidance.routine', [
                'routine' => $routine
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in dailyRoutine method: ' . $e->getMessage());
            
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'An error occurred while generating your daily routine.',
                    'message' => $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'An error occurred while generating your daily routine.']);
        }
    }
}
