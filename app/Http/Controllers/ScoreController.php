<?php

namespace App\Http\Controllers;

use App\Services\ScoreService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScoreController
{
    protected $scoreService;

    public function __construct ( ScoreService $scoreService )
    {
        $this->scoreService = $scoreService;
    }

    // 1) GET — fetch all
    public function index()
    {
    }

    // 2) POST — create
    public function store(Request $request)
    {
    }

    // 3) PUT — update
    public function update(Request $request, string $id)
    {
        $switch = $request->input('switch');
        
        if($switch == 'attempt') {

            // Send to service
            $score = $this->scoreService->decrement($id);
            Log::info($score);

            return response()->json($score);
        }
    }

    // 4) DELETE — delete
    public function destroy(string $id)
    {
    }
}