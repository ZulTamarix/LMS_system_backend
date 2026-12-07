<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class ReportController
{
    protected $reportService;

    public function __construct (
                                    ReportService $reportService, 
                                )
    {
        $this->reportService    = $reportService;
    }

    // 1) GET — fetch all
    public function index( Request $request)
    {
        $usr_id = $request->input('usr_id');
        $switch = $request->input('switch');
        $feature = $request->input('feature');
        // date
        $start = $request->input('start');
        $end = $request->input('end');

        if ($switch == 'staff') {
            if($feature == 'course') {
                $data =  $this->reportService->staff_course($start, $end, $usr_id);
            }
            else if($feature == 'assessment') {
                $data =  $this->reportService->staff_assessment($start, $end, $usr_id);
            }
            else if($feature == 'certificate') {
                $data =  $this->reportService->staff_certificate($start, $end, $usr_id);
            }
            else if($feature == 'payment') {
                $data =  $this->reportService->staff_payment($start, $end, $usr_id);
            }
        }
        else if ($switch == 'admin') {
            if($feature == 'enrollment') {
                $data =  $this->reportService->admin_enrollment($start, $end);
            }
            else if($feature == 'revenue') {
                $data =  $this->reportService->admin_revenue($start, $end);
            }
            else if($feature == 'course') {
                $data =  $this->reportService->admin_course($start, $end);
            }
        }
        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
}