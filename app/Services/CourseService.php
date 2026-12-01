<?php

namespace App\Services;

use App\Models\Course\Course;
use App\Models\Enrollment\Enrollment;

class CourseService
{
    // 1a) GET — fetch all
    public function getAll()
    {
        return Course::all();
    }
    // 1b) Included 'file'
    public function with_file()
    {
        return Course::with('files')->get();
    }
    // 1c) For enrolled course
    public function with_enrollment(string $usr_id, string $extra)
    {
        // 'ALL' --> courses + enrollment status
        if ($extra == 'all') {

            $enrolled_ids = Enrollment::where('erl_usr_id', $usr_id)
                ->pluck('erl_crs_id')
                ->toArray();

            return Course::withCount(['enrollments as total_learner'])->get()->map(function ($course) use ($enrolled_ids) {

                $course->isEnrolled = in_array($course->id, $enrolled_ids)
                    ? true
                    : false;

                return $course;
            });
        }
        // 'MYSELF' --> original code (call 'file')
        else if ($extra == 'myself') {

            $crs_id = Enrollment::where('erl_usr_id', $usr_id)
                ->pluck('erl_crs_id');

            return Course::with('files', 'enrollment', 'files.material')->withCount(['enrollments as total_learner'])->whereIn('id', $crs_id)->get();
        }
    }


    // 2) POST — create
    public function create(array $data)
    {
        return Course::create($data);
    }

    // 3) PUT — update
    public function update(string $id, array $data)
    {
        $course = Course::findOrFail($id);

        $course->update($data);

        return $course;
    }

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $course = Course::findOrFail($id);

        return $course->delete();
    }

    // 5) FIND
    public function find(string $id)
    {
        return Course::findOrFail($id);
    }
}