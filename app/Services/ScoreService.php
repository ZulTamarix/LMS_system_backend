<?php

namespace App\Services;

use App\Models\Enrollment\Score;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScoreService
{
    // 1) GET — fetch all
    public function getAll(string $qst_crs_id)
    {
        return Score::get();
    }

    // 2) POST — create
    public function create(array $data)
    {
        return Score::create($data);
    }

    // 3) PUT — update
    public function decrement(string $id)
    {
        $score = Score::findOrFail($id);
        $score->decrement('scr_attempt');

        // Update 'scr_status' if attempt reaches 0
        if ($score->fresh()->scr_attempt == 0) {
            $score->update([
                'scr_status' => 'fail'
            ]);
        }

        return $score->fresh();
    }

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $course = Score::findOrFail($id);

        return $course->delete();
    }
}