<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class DashboardController
{
    protected $dashboardService;

    public function __construct (
                                    DashboardService $dashboardService, 
                                )
    {
        $this->dashboardService    = $dashboardService;
    }

    // 1) GET — fetch all
    public function index( Request $request)
    {
        $usr_id = $request->input('usr_id');
        $switch = $request->input('switch');

        if ($switch == 'staff') {
            $data = [
                'staff' => [
                    'count'         => $this->dashboardService->staff_count($usr_id)->toArray(),
                    'stat'          => $this->dashboardService->staff_statistic($usr_id)->toArray(),
                    'course'        => $this->dashboardService->staff_course($usr_id)->toArray(),
                    'certificate'   => $this->dashboardService->staff_certificate($usr_id)->toArray(),
                    'courseAll'     => $this->dashboardService->staff_courseAll()->toArray()
                ]
             ];
        }
        else if ($switch == 'admin') {
            $data = [
                'admin' => [
                    'count'  => $this->dashboardService->admin_count(),
                    'chart_enrollment'  => $this->dashboardService->admin_enrollment(),
                    'chart_revenue'  => $this->dashboardService->admin_revenue(),
                    'course'  => $this->dashboardService->admin_course(),
                ]
            ];
        }
        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
}