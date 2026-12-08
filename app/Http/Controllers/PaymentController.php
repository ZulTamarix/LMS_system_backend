<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\PaymentService;
use App\Services\EnrollmentService;
use App\Services\FileService;
use App\Services\MaterialService;
use App\Services\ScoreService;

use Illuminate\Support\Facades\DB;

class PaymentController
{
    
    protected $paymentService;
    protected $enrollmentService;
    protected $fileService;
    protected $materialService;
    protected $scoreService;

    public function __construct (
                                    PaymentService $paymentService,
                                    EnrollmentService $enrollmentService, 
                                    FileService $fileService,
                                    MaterialService $materialService,
                                    ScoreService $scoreService,
                                )
    {
        $this->paymentService       = $paymentService;
        $this->enrollmentService    = $enrollmentService;
        $this->fileService          = $fileService;
        $this->materialService      = $materialService;
        $this->scoreService         = $scoreService;
    }

    // 1) GET — fetch all
    public function index(Request $request)
    {
        $switch = $request->input('switch');
        $usr_id = $request->input('usr_id');

        if($switch == 'staff') {
                
            return response()->json([
                'status' => true,
                'data' => $this->paymentService->with_usrId($usr_id)
            ]);
        }
        else if ($switch == 'admin') {

            return response()->json([
                'status' => true,
                'data' => $this->paymentService->getAll()
            ]);
        }
    }
    
    
    // 2) POST — create
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'pym_erl_id' => 'required|integer',
                'pym_asm_id' => 'nullable|integer',
            ]);

            $payment = [
                'pym_price' => 0,
                'pym_status' => 'pending',
                'pym_reason' => 'Assessment retake',
                'pym_payment_method' => null,
                'pym_payment_no' => null,
                'pym_payment_date' => null,
                'pym_payment_time' => null
            ];

            // Combine both
            $data = array_merge($validated, $payment);
            $this->paymentService->create($data);

            return response()->json([
                'status' => true,
                'data' => $payment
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
            'erl_id' => 'required|integer',
            'erl_crs_id' => 'nullable|integer',
            'erl_asm_id' => 'nullable|integer',
            'switch' => 'required|string',
        ]);

        // if 1 fail, all fail
        $result = DB::transaction(function () use ($id, $validated) {
                
            if ($validated['switch'] == 'enrollment') {

                // 1. update payment status
                $letters = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2));
                $number = random_int(100000, 999999);
                $data = [

                    'pym_price' => '100',
                    'pym_status' => 'paid',
                    'pym_payment_method' => 'card',
                    'pym_payment_no' => $letters . $number,
                    'pym_payment_date' => now()->format('Y-m-d'),
                    'pym_payment_time' => now()->format('H:i'),
                ];
                $payment = $this->paymentService->update($id, $data);

                // 2. 
                    // a. Update enrollment status  
                    $data = [
                        'erl_status' => 'phase_1',
                    ];
                    $payment = $this->enrollmentService->update($validated['erl_id'], $data);
                    // b. Get files belonging to this course
                    $files = $this->fileService->where_courseId($validated['erl_crs_id']);

                    // c. Create score records for each file
                    foreach ($files as $file) {

                        $materialData = [
                            'mat_erl_id' => $validated['erl_id'],
                            'mat_fil_id' => $file->id,
                            'mat_status' => 'pending'
                        ];

                        // Send to service
                        $this->materialService->create($materialData);

                    }

                return $payment;
            }

            else if ($validated['switch'] == 'retake') {

                // 1. update payment status
                $letters = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2));
                $number = random_int(100000, 999999);
                $data = [
                    'pym_price' => '100',
                    'pym_status' => 'paid',
                    'pym_payment_method' => 'card',
                    'pym_payment_no' => $letters . $number,
                    'pym_payment_date' => now()->format('Y-m-d'),
                    'pym_payment_time' => now()->format('H:i'),
                ];
                $payment = $this->paymentService->update($id, $data);

                // 2. Reset score attempt
                $score = $this->scoreService->increment($validated['erl_id'], $validated['erl_asm_id']);

                return $score;

            }


        });

        return response()->json([
            'status' => true,
            'data' => $result
        ]);
    }
}
