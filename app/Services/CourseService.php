<?php

namespace App\Services;
use Illuminate\Support\Facades\Storage;

use App\Models\Course\Course;
use App\Models\Enrollment\Enrollment;

class CourseService
{
    // 1a) GET — fetch all
    public function getAll()
    {
        return Course::all();
    }
    public function where_Id(string $id)
    {
        return Course::find($id);
    }
    // 1b) Included 'file'
    public function with_file()
    {
        return Course::with('files.course', 'category')->get();
    }
    // 1c) Only if has assessmnet
    public function where_without_assessment()
    {
        return Course::where('crs_isAssessment', 1)->where('crs_isPublish', 0)->get();
    }
    // 1d) For enrolled course
    public function with_enrollment(string $usr_id, string $extra)
    {
        // 'ALL' --> courses + enrollment status
        if ($extra == 'all') {

            $enrolled_ids = Enrollment::where('erl_usr_id', $usr_id)
                ->pluck('erl_crs_id')
                ->toArray();

            return Course::with('category')
                        ->withCount(['enrollments as total_learner'])
                        ->whereHas('files')
                        ->where(function ($query) {
                        $query->where('crs_isAssessment', 0)
                            ->orWhereHas('assessments');
                        })
                        ->where('crs_isPublish', 1)
                        ->get()
                        ->map(function ($course) use ($enrolled_ids) {

                            $course->isEnrolled = in_array($course->id, $enrolled_ids)
                                ? true
                                : false;

                            return $course;
                        }
            );
        }
        // 'MYSELF' --> original code (call 'file')
        else if ($extra == 'myself') {

            return Course::with([
                // only fetch if it has material
                'files' => function ($query) use ($usr_id) {
                    $query->whereHas('material', function ($query) use ($usr_id) {
                        $query->whereIn(
                            'mat_erl_id',
                            Enrollment::where('erl_usr_id', $usr_id)->pluck('id')
                        );
                    })->with([
                        'material' => function ($query) use ($usr_id) {
                            $query->whereIn(
                                'mat_erl_id',
                                Enrollment::where('erl_usr_id', $usr_id)->pluck('id')
                            );
                        }
                    ]);
                },
                'enrollment' => function ($query) use ($usr_id) {
                    $query->where('erl_usr_id', $usr_id);
                }
            ])
            ->withCount(['enrollments as total_learner'])
            ->whereHas('enrollment', function ($query) use ($usr_id) {
                $query->where('erl_usr_id', $usr_id);
            })
            ->get();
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

        // Delete physical file from storage
        if ($course->crs_thumbnail && Storage::disk('public')->exists($course->crs_thumbnail)) {
            Storage::disk('public')->delete($course->crs_thumbnail);
        }

        // Delete database record
        return $course->delete();
    }

    // 5) FIND
    public function find(string $id)
    {
        return Course::findOrFail($id);
        
    }
}