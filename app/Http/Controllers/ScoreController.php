<?php

namespace App\Http\Controllers;

use App\Services\ScoreService;
use App\Services\EnrollmentService;
use App\Services\AssessmentService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScoreController
{
    protected $scoreService;
    protected $enrollmentService;
    protected $assessmentService;

    public function __construct ( 
                                    ScoreService $scoreService,
                                    EnrollmentService $enrollmentService,
                                    AssessmentService $assessmentService
                                )
    {
        $this->scoreService = $scoreService;
        $this->enrollmentService = $enrollmentService;
        $this->assessmentService = $assessmentService;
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
        $validated = $request->validate([
            'erl_id'        => 'nullable|integer',
            'crs_id'        => 'nullable|integer',
            'erl_progress'  => 'nullable|integer',
            'scr_score'     => 'nullable|string'
        ]);

        if($switch == 'attempt') {

            // a) Decrement
            $score = $this->scoreService->decrement($id);
            // b) Set score
            $data = [
                'scr_score' => $validated['scr_score']
            ];
            $score = $this->scoreService->update($id, $data);

            return response()->json($score);
        }
        else if($switch == 'passed') {

            // if 1 fail, all fail
            DB::transaction(function () use ($id, $validated) {
                // a) set status
                $this->scoreService->updateStatus($id, 'passed');
                // b) Set score
                $data = [
                    'scr_score' => $validated['scr_score']
                ];
                $this->scoreService->update($id, $data);

                // c) Get total assessments belonging to this course
                $assessments = $this->assessmentService->where_courseId($validated['crs_id']);
                $assessments_total = $assessments->where('asm_status', '!=', 'inactive')->count();

                // d) add progress percentage based on (50% / assessment_total)
                $progress = ceil(50 / $assessments_total);

                // d) get current enrollment.erl_progress
                $assessments = $this->assessmentService->where_courseId($validated['crs_id']);

                // e) increase progress
                $erl_id = $validated['erl_id'];
                $updated = [
                    'erl_progress' => $progress,
                ];
                $this->enrollmentService->increment($erl_id, $updated);
            });

        }
    }

    // 4) DELETE — delete
    public function destroy(string $id)
    {
    }
}