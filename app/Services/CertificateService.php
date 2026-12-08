<?php

namespace App\Services;

use App\Models\Enrollment\Certificate;
use App\Models\Enrollment\Enrollment;

class CertificateService
{
    // 1) GET — fetch all
    public function where_erlId(string $usrId)
    {
        return Enrollment::with (
                                    'certificate',
                                    'course',
                                    'course.category',
                                    'user'
                                )
            ->where('erl_usr_id', $usrId)
            ->whereHas('certificate')
            ->get();
    }

    // 2) POST — create
    public function create(array $data)
    {
        return Certificate::create($data);
    }
}