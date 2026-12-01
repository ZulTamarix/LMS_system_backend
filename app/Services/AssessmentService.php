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
        $asm_id = Score::where('scr_usr_id', $usr_id)
            ->pluck('scr_asm_id');

        return Assessment::with('course', 'questions', 'score')->whereIn('id', $asm_id)->get();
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

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $course = Assessment::findOrFail($id);

        return $course->delete();
    }
}