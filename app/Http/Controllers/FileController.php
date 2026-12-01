<?php

namespace App\Http\Controllers;

use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileController
{
    protected $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    // 1) GET — fetch all
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => $this->fileService->getAll()
        ]);
    }

    // 2) POST — create
    public function store(Request $request)
    {
        Log::info($request);
        try {
            $validated = $request->validate([
                'fil_crs_id'       => 'nullable|exists:course,id',
                // 'fil_file'         => 'required|string',
                'fil_file'         => 'required|file|mimes:pdf,mp4|max:512000',
                'fil_order'        => 'required|integer',
                'fil_title'        => 'required|string|max:255',
                'fil_description'  => 'required|string',
                'fil_type'         => 'required|string',
                'fil_size'         => 'required|integer',
                'fil_duration'     => 'required|integer',
                'fil_isRequired'   => 'required|integer',
                'fil_status'       => 'required|string|max:255',
            ]);
            
            // Upload file to storage/app/public/File
            $validated['fil_file'] = $request->file('fil_file')->store('File', 'public');

            // Send to service
            $file = $this->fileService->create($validated);

            return response()->json([
                'status' => true,
                'data' => $file
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'data' => $e->getMessage()
            ], 500);
        }
    }

    // 3) PUT — update
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'fil_crs_id'       => 'nullable|exists:course,id',
            'fil_file'         => 'nullable|file|mimes:pdf,mp4|max:512000',
            'fil_order'        => 'required|integer',
            'fil_title'        => 'required|string|max:255',
            'fil_description'  => 'required|string',
            'fil_type'         => 'required|string',
            'fil_size'         => 'required|integer',
            'fil_duration'     => 'required|integer',
            'fil_isRequired'   => 'required|integer',
            'fil_status'       => 'required|string|max:255',
        ]);

        // Check if user uploaded a new file
        if ($request->hasFile('fil_file')) {

            // Get existing file
            $existingFile = $this->fileService->find($id);

            // Delete old file
            if ($existingFile->fil_file && Storage::disk('public')->exists($existingFile->fil_file)) {
                Storage::disk('public')->delete($existingFile->fil_file);
            }

            // Upload new file
            $validated['fil_file'] = $request->file('fil_file')->store('File', 'public');
        }

        $file = $this->fileService->update($id, $validated);

        return response()->json([
            'status' => true,
            'data' => $file
        ]);
    }

    // 4) DELETE — delete
    public function destroy(string $id)
    {
        $this->fileService->delete($id);

        return response()->json([
            'message' => 'File deleted successfully'
        ]);
    }
}