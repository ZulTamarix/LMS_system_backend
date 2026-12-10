<?php

namespace App\Services;

use App\Models\Enrollment\Score;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScoreService
{
    // 1a) GET — fetch all
    public function getAll(string $qst_crs_id)
    {
        return Score::get();
    }    
    // 1b) Get material based on 'enrollment'
    public function where_enrollId(string $erl_id)
    {
        return Score::where('scr_erl_id', $erl_id)->get();
    }

    // 2) POST — create
    public function create(array $data)
    {
        return Score::create($data);
    }

    // 3a) PUT - update normal
    public function update(string $id, array $data)
    {
        $score = Score::findOrFail($id);

        $score->update($data);

        return $score;
    }
    // 3b) PUT — decrement 'attempt'
    public function decrement(string $id)
    {
        $score = Score::findOrFail($id);
        $score->decrement('scr_attempt');

        // Update 'scr_status' if attempt reaches 0
        if ($score->fresh()->scr_attempt == 0) {
            $this->updateStatus($id, 'failed');
        }

        return $score->fresh();
    }
    // 3c) PUT — Update 'status' to 'pass'
    public function updateStatus(string $id, string $status)
    {
        $score = Score::findOrFail($id);
        $score->update([
            'scr_status' => $status
        ]);

        return $score;
    }
    // 3d) PUT — Update 'attempt' to 3
    public function increment(string $erl_id, string $asm_id)
    {
        $score = Score::
              where('scr_erl_id', $erl_id)
            ->where('scr_asm_id', $asm_id)
            ->firstOrFail();

        $score->update([
            'scr_attempt' => 3,
            'scr_status' => 'pending'
        ]);

        return $score;
    }

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $course = Score::findOrFail($id);

        return $course->delete();
    }
}