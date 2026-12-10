<?php

namespace App\Http\Controllers;

use App\Services\EnrollmentService;
use App\Services\FileService;
use App\Services\MaterialService;
use App\Services\AssessmentService;
use App\Services\ScoreService;
use App\Services\CertificateService;
use App\Services\PaymentService;
use App\Services\CourseService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentController
{
    protected $enrollmentService;

    protected $fileService;
    protected $materialService;

    protected $assessmentService;
    protected $scoreService;

    protected $certificateService;
    protected $paymentService;

    protected $courseService;

    public function __construct (
                                    EnrollmentService $enrollmentService, 
                                    FileService $fileService,
                                    MaterialService $materialService,

                                    AssessmentService $assessmentService,
                                    ScoreService $scoreService,

                                    CertificateService $cerService,
                                    PaymentService $paymentService,

                                    CourseService $courseService,
                                )
    {
        $this->enrollmentService    = $enrollmentService;
        $this->fileService          = $fileService;
        $this->materialService      = $materialService;
        $this->assessmentService    = $assessmentService;
        $this->scoreService         = $scoreService;
        $this->certificateService   = $cerService;
        $this->paymentService       = $paymentService;
        $this->courseService        = $courseService;
    }

    
    // 0) SHOW — fetch by id
    public function show(string $usrId)
    {
        $data = $this->certificateService->where_erlId($usrId);

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    // 1) GET — fetch all
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => $this->enrollmentService->getAll()
        ]);
    }

    // 2) POST — create
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'erl_usr_id'    => 'required|integer',
                'erl_crs_id'    => 'required|integer',
                'version'       => 'required|string',
            ]);
            $validated['erl_progress'] = 0;

            $result = DB::transaction(function () use ($validated) {
                if($validated['version'] == 'paid') {

                    // 0. Set status
                    $validated['erl_status'] = 'pending';

                    // 1. Create enrollment
                    $enrollment = $this->enrollmentService->create($validated);

                    // 2. Create payment record
                    $payment = [
                        'pym_erl_id' => $enrollment->id,
                        'pym_price' => 0,
                        'pym_status' => 'pending',
                        'pym_reason' => 'Course enrollment',
                        'pym_payment_method' => null,
                        'pym_payment_no' => null,
                        'pym_payment_date' => null,
                        'pym_payment_time' => null
                    ];
                    $this->paymentService->create($payment);

                    return $enrollment;
                }
                else {
                    // 0. Set status
                    $validated['erl_status'] = 'phase_1';

                    // 1. Create enrollment
                    $enrollment = $this->enrollmentService->create($validated);

                    // 2. Get files belonging to this course
                    $files = $this->fileService->where_courseId($validated['erl_crs_id']);

                    // 3. Create score records for each file
                    foreach ($files as $file) {

                        $materialData = [
                            'mat_erl_id' => $enrollment->id,
                            'mat_fil_id' => $file->id,
                            'mat_status' => 'pending'
                        ];

                        // Send to service
                        $this->materialService->create($materialData);

                    }

                    return $enrollment;
                }

            });

            return response()->json([
                'status' => true,
                'data' => $result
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
        $switch = $request->input('switch');

        $validated = $request->validate([
            'fil_id'        => 'nullable|integer',
            'crs_id'        => 'nullable|integer',
            'erl_id'        => 'nullable|integer',
            'erl_progress'  => 'nullable|integer',
        ]);

        // a. update progress
        if ($switch == 'progress') {
                Log::info($id);
                Log::info($validated);

            // if 1 fail, all fail
            $result = DB::transaction(function () use ($validated, $id) {

                // a. Send to service
                $enrollment = $this->enrollmentService->update($id, $validated);
                // b. Update 'enrollment_material' status based on 'fil_id'
                $this->materialService->updateStatus(
                    $validated['fil_id'],
                    'completed'
                );

                return $enrollment;
            });
        }

        // b. update status to 'phase_2
        else if ($switch == 'phase_2') {
            
            // if 1 fail, all fail
            $result = DB::transaction(function () use ($validated, $id) {
                
                // 2. Update enrollment status
                    $validated['erl_status'] = 'phase_2';
                    $enrollment = $this->enrollmentService->update($id, $validated);

                // 3. Create data for 'score' table based on course
                    // a. Get score belonging to this enrollment
                    $assessments = $this->assessmentService->where_courseId($validated['crs_id']);
                    // b. Create score records for each assessment
                    foreach ($assessments as $assessment) {

                        $scoreData = [
                            'scr_erl_id' => $validated['erl_id'],
                            'scr_asm_id' => $assessment->id,
                            'scr_attempt' => 3,
                            'scr_score' => 0,
                            'scr_status' => 'pending'
                        ];

                        // Send to service
                        $this->scoreService->create($scoreData);

                    }

                return $enrollment;
            });
        }

        // c. update status to 'phase_3'
        else if ($switch == 'phase_3') {
            
            // if 1 fail, all fail
            $result = DB::transaction(function () use ($validated, $id) {
                
                // a. Update enrollment status
                $validated['erl_status'] = 'phase_3';
                $enrollment = $this->enrollmentService->update($id, $validated);

                // b. Create data for 'certificate' table based on enrollment
                $letters = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2));
                $number = random_int(100000, 999999);

                $data = [
                    'crt_erl_id' => $validated['erl_id'],
                    'crt_no' => $letters . $number,
                    'crt_date_completed' => now()->format('Y-m-d'),
                ];
                $this->certificateService->create($data);

                return $enrollment;
            });
        }
        return response()->json([
            'status' => true,
            'data' => $result
        ], 201);
    }

    // 4) DELETE — delete
    public function destroy(string $id)
    {
        $this->enrollmentService->delete($id);

        return response()->json([
            'message' => 'Enrollment deleted successfully'
        ]);
    }
}