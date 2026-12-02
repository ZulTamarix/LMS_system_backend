<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PaymentService;

class PaymentController
{
    
    protected $paymentService;

    public function __construct (
                                    PaymentService $paymentService
                                )
    {
        $this->paymentService    = $paymentService;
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
}
