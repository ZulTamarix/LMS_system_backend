<?php

namespace App\Services;
use Illuminate\Support\Facades\Storage;

use App\Models\Course\File;

class FileService
{
    // 1a) GET — fetch all
    public function getAll()
    {
        return File::all();
    }
    // 1b) Get file based on 'course'
    public function where_courseId(string $courseId)
    {
        return File::where('fil_crs_id', $courseId)->where('fil_status', 'active')->get();
    }

    // 2) POST — create
    public function create(array $data)
    {
        return File::create($data);
    }

    // 3) PUT — update
    public function update(string $id, array $data)
    {
        $file = File::findOrFail($id);

        $file->update($data);

        return $file;
    }

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $file = File::findOrFail($id);

        // Delete physical file from storage
        if ($file->fil_file && Storage::disk('public')->exists($file->fil_file)) {
            Storage::disk('public')->delete($file->fil_file);
        }

        // Delete database record
        return $file->delete();
    }
    public function delete_by_course(string $crsId)
    {
        $files = File::where('fil_crs_id', $crsId)->get();

        foreach ($files as $file) {
            // Delete physical file from storage
            if ($file->fil_file && Storage::disk('public')->exists($file->fil_file)) {
                Storage::disk('public')->delete($file->fil_file);
            }

            // Delete database record
            $file->delete();
        }

        return true;
    }

    // 5) FIND
    public function find(string $id)
    {
        return File::findOrFail($id);
    }

}