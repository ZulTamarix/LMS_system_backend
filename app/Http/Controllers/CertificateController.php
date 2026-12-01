<?php

namespace App\Http\Controllers;

use App\Services\CertificateService;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CertificateController
{
    protected $certificateService;

    public function __construct ( CertificateService $certificateService )
    {
        $this->certificateService = $certificateService;
    }

    // 1) GET — fetch all
    public function show($usrId)
    {
        $data = $this->certificateService->where_erlId($usrId);

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
}