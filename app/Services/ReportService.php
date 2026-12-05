<?php

namespace App\Services;

use App\Models\Course\Course;
use Illuminate\Support\Facades\Log;

use App\Models\User\User;

class ReportService
{
    // 1a) 
    public function count_learner()
    {
        return User::where('usr_role', 'user')->count();
    }
    // 1b) 
    public function count_course_free()
    {
        return Course::where('crs_isPaid', 0)->count();
    }
    public function count_course_paid()
    {
        return Course::where('crs_isPaid', 1)->count();
    }
}