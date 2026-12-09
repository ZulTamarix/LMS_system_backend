<?php

namespace App\Http\Controllers;

use App\Services\AssessmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AssessmentController
{
    protected $assessmentService;

    public function __construct(AssessmentService $assessmentService)
    {
        $this->assessmentService = $assessmentService;
    }

    // 1a) GET — fetch all
    public function index(Request $request)
    {
        $switch = $request->input('switch');
        $usr_id = $request->input('usr_id');

        if($switch == 'staff') {
            return response()->json([
                'status' => true,
                'data' => $this->assessmentService->with_enrollment($usr_id)
            ]);
        }
        else if($switch == 'admin') {
            return response()->json([
                'status' => true,
                'data' => $this->assessmentService->with_course_question()
            ]);
        }
    }

    // 2) POST — create
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'asm_crs_id'             => 'required|integer',
                'asm_title'              => 'required|string|max:255',
                'asm_question_total'     => 'required|integer|min:1',
                'asm_question_required'  => 'required|integer|min:1',
                'asm_timeLimit'          => 'required|integer|min:1',
                'asm_price_retake'       => 'required|numeric|min:1',
                'asm_status'             => 'required|string|in:active,inactive',
            ]);

            // Send to service
            $assessment = $this->assessmentService->create($validated);

            return response()->json([
                'status' => true,
                'data' => $assessment
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'data' => $e->getMessage()
            ], 500);
        }
    }

    // 3) PUT — update
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'asm_crs_id'             => 'required|integer',
            'asm_title'              => 'required|string|max:255',
            'asm_question_total'     => 'required|integer|min:1',
            'asm_question_required'  => 'required|integer|min:1',
            'asm_timeLimit'          => 'required|integer|min:1',
            'asm_price_retake'       => 'required|numeric|min:1',
            'asm_status'             => 'required|string|in:active,inactive',
        ]);

        $assessment = $this->assessmentService->update($id, $validated);

        return response()->json($assessment);
    }
}