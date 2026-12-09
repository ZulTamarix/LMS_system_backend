<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

use App\Models\Course\Assessment;
use App\Models\Enrollment\Enrollment;
use App\Models\Enrollment\Score;

class AssessmentService
{
    // 1) GET — fetch all
    public function getAll()
    {
        return Assessment::all();
    }
    // 1b) Included 'course' and 'question'
    public function with_course_question()
    {
        return Assessment::with('course', 'questions')->get();
    }
    // 1c) Get assessment based on 'course'
    public function where_courseId(string $courseId)
    {
        return Assessment::where('asm_crs_id', $courseId)->get();
    }
    // 1d) For enrolled course
    public function with_enrollment(string $usr_id)
    {
        // // 1. Get enrollment IDs belonging to user
        // $enrollment_ids = Enrollment::where('erl_usr_id', $usr_id)
        //     ->pluck('id');

        // // 2. Get assessment IDs from score table
        // $asm_ids = Score::whereIn('scr_erl_id', $enrollment_ids)
        //     ->pluck('scr_asm_id');

        // // 3. Get assessments
        // return Assessment::with('questions', 'score', 'payment', 'course', 'course.enrollment')->whereIn('id', $asm_ids)->get();

        // 1. Get enrollment IDs belonging to user
        $enrollment_ids = Enrollment::where('erl_usr_id', $usr_id)
            ->pluck('id');

        // 2. Get assessment IDs from score table
        $asm_ids = Score::whereIn('scr_erl_id', $enrollment_ids)
            ->pluck('scr_asm_id');

        // 3. Get assessments
        return Assessment::with([
                'questions',
                'score' => function ($query) use ($enrollment_ids) {
                    $query->whereIn('scr_erl_id', $enrollment_ids);
                },
                'payment' => function ($query) use ($enrollment_ids) {
                    $query->whereIn('pym_erl_id', $enrollment_ids);
                },
                'course',
                'course.enrollment' => function ($query) use ($usr_id) {
                    $query->where('erl_usr_id', $usr_id);
                }
            ])
            ->whereIn('id', $asm_ids)
            ->get();
    }



    // 2) POST — create
    public function create(array $data)
    {
        return Assessment::create($data);
    }

    // 3) PUT — update
    public function update(string $id, array $data)
    {
        $course = Assessment::findOrFail($id);
        $course->update($data);

        return $course;
    }
}