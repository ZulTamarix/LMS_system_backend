<?php

namespace App\Services;

use App\Models\Enrollment\Material;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MaterialService
{
    // 1) GET — fetch all
    public function getAll(string $qst_crs_id)
    {
        return Material::get();
    }   

    // 2) POST — create
    public function create(array $data)
    {
        return Material::create($data);
    }

    // 3) PUT - Update material status based on 'fil_id'
    public function updateStatus(string $filId, string $status)
    {
        return Material::where('mat_fil_id', $filId)
            ->update([
                'mat_status' => $status
            ]);
    }

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $course = Material::findOrFail($id);

        return $course->delete();
    }
}