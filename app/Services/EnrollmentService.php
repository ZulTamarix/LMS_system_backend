<?php

namespace App\Services;

use App\Models\Enrollment\Enrollment;

class EnrollmentService
{
    // 1) GET — fetch all
    public function getAll()
    {
        return Enrollment::all();
    }

    // 2) POST — create
    public function create(array $data)
    {
        return Enrollment::create($data);
    }

    // 3a) PUT — update
    public function update(string $id, array $data)
    {
        $enrollment = Enrollment::findOrFail($id);

        $enrollment->update($data);

        return $enrollment;
    }
    // 3b) PUT — increment progress
    public function increment(string $id, array $data)
    {
        $enrollment = Enrollment::findOrFail($id);

        // $enrollment->erl_progress += $data['erl_progress'];
        $enrollment->erl_progress = min(100, $enrollment->erl_progress + $data['erl_progress']); //prevent exceeding 100
        $enrollment->save();

        return $enrollment;
    }

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $enrollment = Enrollment::findOrFail($id);

        return $enrollment->delete();
    }

    // 5) FIND
    public function find(string $id)
    {
        return Enrollment::findOrFail($id);
    }
}