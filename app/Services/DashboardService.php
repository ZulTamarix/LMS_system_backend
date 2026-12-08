<?php

namespace App\Services;

use App\Models\Course\Course;
use App\Models\Enrollment\Certificate;
use App\Models\Enrollment\Enrollment;
use App\Models\Enrollment\Payment;
use Illuminate\Support\Facades\Log;

use App\Models\User\User;

class DashboardService
{

    #region 1) --> staff

        // a)
        public function staff_count(string $usr_id)
        {

            // '3' data
            $data = Enrollment::where('erl_usr_id', $usr_id)
                ->selectRaw('
                    COUNT(*) as                                             count_total,
                    SUM(CASE WHEN erl_progress = 100 THEN 1 ELSE 0 END) as  count_completed,
                    CEIL(AVG(erl_progress)) as                              count_average_progress
                ')
                ->first();

            // '1' data
            $data->count_certificate = Certificate::whereIn('crt_erl_id', function ($query) use ($usr_id) {
                $query->select('id')
                    ->from('enrollment')
                    ->where('erl_usr_id', $usr_id);
            })->count();

            return $data;
        }
        // b) statistic
        public function staff_statistic(string $usr_id)
        {
            // '3' data
                $data = Enrollment::where('erl_usr_id', $usr_id)
                    ->selectRaw('
                        SUM(CASE WHEN erl_progress = 100 THEN 1 ELSE 0 END) as stat_completed,
                        SUM(CASE WHEN erl_progress > 0 AND erl_progress < 100 THEN 1 ELSE 0 END) as stat_pending,
                        SUM(CASE WHEN erl_progress = 0 THEN 1 ELSE 0 END) as stat_notStarted
                    ')
                    ->first();

            // '1' data
                $data->stat_notEnrolled = max(0, Course::count() - Enrollment::where('erl_usr_id', $usr_id)->count());

            return $data;
        }
        // c) course
        public function staff_course(string $usr_id)
        {
            $crs_id = Enrollment::where('erl_usr_id', $usr_id)
                ->pluck('erl_crs_id');

            return Course::with(['enrollment' => function ($query) use ($usr_id) {
                $query->where('erl_usr_id', $usr_id)
                    ->select('erl_crs_id', 'erl_progress', 'erl_status');
            }])
            ->whereIn('id', $crs_id)
            ->get(['id', 'crs_title'])
            ->map(function ($course) {
                return [
                    'id' => $course->id,
                    'crs_title' => $course->crs_title,
                    'erl_progress' => $course->enrollment->erl_progress,
                    'erl_status' => $course->enrollment->erl_status,
                ];
            });
        }
        // d) certificate
        public function staff_certificate(string $usrId)
        {
            return Enrollment::with (
                                        'certificate',
                                        'course',
                                    )
                ->where('erl_usr_id', $usrId)
                ->whereHas('certificate')
                ->latest('created_at')
                ->limit(3)
                ->get()
                ->map(function ($enrollment) {
                    return [
                        'id' => $enrollment->id,
                        'crs_title' => $enrollment->course->crs_title,
                        'crt_no' => $enrollment->certificate->crt_no,
                        'crt_date_completed' => $enrollment->certificate->crt_date_completed,
                    ];
                });
        }
        // e) course all
        public function staff_courseAll()
        {
            return Course::latest('created_at')
                ->limit(3)
                ->get()
                ->map(function ($course) {
                    return [
                        'id' => $course->id,
                        'crs_title' => $course->crs_title,
                        'category' => $course->category->cat_name,
                        'created_date' => $course->created_at->format('Y-m-d')
                    ];
                });
        }

    #endregion

    #region 2) --> admin
        // a) 
        public function admin_count()
        {
            // return $data;
            return [
                'count_user'        => User::where('usr_role', 'user')->count(),
                'count_course'      => Course::count(),
                'count_enrollment'  => Enrollment::count(),
                'count_revenue'     => Payment::whereYear('created_at', now()->year)
                                                ->sum('pym_price'),
            ];
        }
        // b) 
        public function admin_enrollment()
        {
            $enrollments = Enrollment::whereYear('created_at', now()->year)
                ->get()
                ->groupBy(function ($enrollment) {
                    return \Carbon\Carbon::parse($enrollment->created_at)->month;
                });

            $data = collect(range(1, 12))->map(function ($month) use ($enrollments) {
                return [
                    'x_axis' => \Carbon\Carbon::create()->month($month)->format('M'),
                    'y_axis' => $enrollments->get($month, collect())->count()
                ];
            });

            return $data;
        }
        // c) 
        public function admin_revenue()
        {
            $payments = Payment::whereYear('pym_payment_date', now()->year)
                ->get()
                ->groupBy(function ($payment) {
                    return \Carbon\Carbon::parse($payment->pym_payment_date)->month;
                });

            $data = collect(range(1, 12))->map(function ($month) use ($payments) {
                return [
                    'x_axis' => \Carbon\Carbon::create()->month($month)->format('M'),
                    'y_axis' => $payments->get($month, collect())->sum('pym_price')
                ];
            });

            return $data;
        }        
        // d) 
        public function admin_course()
        {
            $data = Course::withCount(['enrollments as total_learner' => 
                        function ($query) {
                            $query  ->whereMonth('enrollment.created_at', now()->month)
                                    ->whereYear('enrollment.created_at', now()->year);
                        }
                    ])
                    ->get()
                    ->map(function ($course) {
                        return [
                            'id' => $course->id,
                            'title' => $course->crs_title,
                            'total_learner' => $course->total_learner
                        ];
                    });

            return $data;
        }

    #endregion
}