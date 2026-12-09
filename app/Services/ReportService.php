<?php

namespace App\Services;

use App\Models\Course\Assessment;
use App\Models\Course\Course;
use App\Models\Enrollment\Certificate;
use App\Models\Enrollment\Enrollment;
use App\Models\Enrollment\Payment;
use App\Models\Enrollment\Score;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

use App\Models\User\User;

class ReportService
{

    #region 1) --> staff
        // a) 
        public function staff_course(string $start, string $end, string $usr_id)
        {
            // get course based on 'usr_id'
            $crs_id = Enrollment::where('erl_usr_id', $usr_id)->pluck('erl_crs_id');
            $data =  Course::with('enrollment', 'category')
                            // ->whereBetween('created_at', [$start, $end])
                            ->whereBetween('created_at', [
                                Carbon::parse($start)->startOfDay(),
                                Carbon::parse($end)->endOfDay()
                            ])
                            ->whereIn('id', $crs_id)
                            ->get()
                            ->map(function ($course) {
                                return [
                                    'id' => $course->id,
                                    'title' => $course->crs_title,
                                    'category' => $course->category->cat_name,
                                    'date_enrollment' => $course->enrollment->created_at->format('Y-m-d'),
                                    'progress' => $course->enrollment->erl_progress,
                                    'status' => $course->enrollment->erl_status,
                                    // 'date_completed' => $course->enrollment->updated_at->format('Y-m-d'),
                                ];
                            });

            return $data;
        }
        // b) 
        public function staff_assessment(string $start, string $end, string $usr_id)
        {
            // get assessment based on 'usr_id'
            $erl_id = Enrollment::where('erl_usr_id', $usr_id)->pluck('id');
            $asm_id = Score::whereIn('scr_erl_id', $erl_id)->pluck('scr_asm_id');


            $data =  Assessment::with('score', 'course')
                            // ->whereBetween('created_at', [$start, $end])
                            ->whereBetween('created_at', [
                                Carbon::parse($start)->startOfDay(),
                                Carbon::parse($end)->endOfDay()
                            ])
                            ->whereIn('id', $asm_id)
                            ->get()
                            ->map(function ($assessment) {
                                return [
                                    'id' => $assessment->id,
                                    'course' => $assessment->course->crs_title,
                                    'assessment' => $assessment->asm_title,
                                    'attempt' => $assessment->score->scr_attempt,
                                    'score' => $assessment->score->scr_score,
                                    'result' => $assessment->score->scr_status,
                                    'date_attempted' => $assessment->score->updated_at->format('Y-m-d'),
                                 ];
                            });

            return $data;
        }
        // c) 
        public function staff_certificate(string $start, string $end, string $usr_id)
        {
            // get enrollment based on 'usr_id'
            $erl_id = Enrollment::where('erl_usr_id', $usr_id)->pluck('id');
            $data =  Certificate::with('enrollment.course')
                            // ->whereBetween('created_at', [$start, $end])
                            ->whereBetween('created_at', [
                                Carbon::parse($start)->startOfDay(),
                                Carbon::parse($end)->endOfDay()
                            ])
                            ->whereIn('crt_erl_id', $erl_id)
                            ->get()
                            ->map(function ($certificate) {
                                return [
                                    'id' => $certificate->id,
                                    'certificate_ID' => $certificate->crt_no,
                                    'course' => $certificate->enrollment->course->crs_title,
                                    'date_issued' => $certificate->created_at->format('Y-m-d')
                                  ];
                            });
            return $data;
        }   
        // d) 
        public function staff_payment(string $start, string $end, string $usr_id)
        {
            // get enrollment based on 'usr_id'
            $erl_id = Enrollment::where('erl_usr_id', $usr_id)->pluck('id');

            $data =  Payment::with('enrollment.course')
                            // ->whereBetween('created_at', [$start, $end])
                            ->whereBetween('created_at', [
                                Carbon::parse($start)->startOfDay(),
                                Carbon::parse($end)->endOfDay()
                            ])
                            ->whereIn('pym_erl_id', $erl_id)
                            ->get()
                            ->map(function ($payment) {
                                return [
                                    'id' => $payment->id,
                                    'payment_ID' => $payment->pym_payment_no,
                                    'type' => $payment->pym_reason,
                                    'course' => $payment->enrollment->course->crs_title,
                                    'amount' => $payment->pym_price,
                                    'date_payment' => $payment->pym_payment_date,
                                    'status' => $payment->pym_status,
                                  ];
                            });

            return $data;
        }


    #endregion

    #region 2) --> admin
        // a) 
        public function admin_enrollment(string $start, string $end)
        {
            $data = Enrollment::with('user', 'course')
                    // ->whereBetween('created_at', [$start, $end])
                    ->whereBetween('created_at', [
                        Carbon::parse($start)->startOfDay(),
                        Carbon::parse($end)->endOfDay()
                    ])
                    ->get()
                    ->map(function ($enrollment) {
                        return [
                            'id' => $enrollment->id,
                            'learner' => $enrollment->user->usr_name,
                            'title' => $enrollment->course->crs_title,
                            'payment' => $enrollment->course->crs_type,
                            'date_enrollment' => $enrollment->created_at->format('Y-m-d'),
                            'progress' => $enrollment->erl_progress,
                            'status' => $enrollment->erl_status
                        ];
                    });

            return $data;
        }
        // b) 
        public function admin_revenue(string $start, string $end)
        {
            $data = Payment::with('enrollment', 'enrollment.user', 'enrollment.course')
                    ->where('pym_status','paid')
                    // ->whereBetween('created_at', [$start, $end])
                    ->whereBetween('created_at', [
                        Carbon::parse($start)->startOfDay(),
                        Carbon::parse($end)->endOfDay()
                    ])
                    ->get()
                    ->map(function ($payment) {
                        return [
                            'id' => $payment->id,
                            'learner' => $payment->enrollment->user->usr_name,
                            'course' => $payment->enrollment->course->crs_title,
                            'amount' => $payment->pym_price,
                            'date_payment' => $payment->pym_payment_date,
                            'status' => $payment->pym_status,
                        ];
                    });

            return $data;
        }
        // c)
        public function admin_course(string $start, string $end)
        {
            $data = Course::withCount([
                    'enrollments as total_learner',
                    'enrollments as completed' => function ($query) {
                        $query->where('erl_progress', 100);
                    },
                    'enrollments as in_progress' => function ($query) {
                        $query->where('erl_progress', '!=', 100);
                    },
                ])
                // ->whereBetween('created_at', [$start, $end])
                ->whereBetween('created_at', [
                    Carbon::parse($start)->startOfDay(),
                    Carbon::parse($end)->endOfDay()
                ])
                ->get()
                ->map(function ($course) {

                    // check average
                    $rate_completion = $course->total_learner > 0
                        ? round(($course->completed / $course->total_learner) * 100, 2)
                    : 0;

                    return [
                        'id' => $course->id,
                        'title' => $course->crs_title,
                        'type' => $course->crs_type,
                        'total_learner' => $course->total_learner,
                        'completed' => $course->completed,
                        'in_progress' => $course->in_progress,
                        'rate_completion' => $rate_completion
                    ];
                });

            return $data;
        }

    #endregion
}