<?php

namespace App\Http\Controllers;

use App\Services\CourseService;
use App\Services\AssessmentService;
use App\Services\QuestionService;
use App\Services\FileService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CourseController
{
    protected $courseService;
    protected $assessmentService;
    protected $questionService;
    protected $fileService;

    public function __construct (
                                    CourseService $courseService,
                                    AssessmentService $assessmentService,
                                    QuestionService $questionService,
                                    FileService $fileService
                                ) 
    {
        $this->courseService = $courseService;
        $this->assessmentService = $assessmentService;
        $this->questionService = $questionService;
        $this->fileService = $fileService;
    }

    // 1) GET — fetch all
    public function index(Request $request)
    {
        $switch = $request->input('switch');
        $extra = $request->input('extra');
        $usr_id = $request->input('usr_id');

        if($switch == 'staff') {
                
            return response()->json([
                'status' => true,
                'data' => $this->courseService->with_enrollment($usr_id, $extra)
            ]);
        }
        else if ($switch == 'admin') {
            if($extra == 'crs_isAssessment') {
                return response()->json([
                    'status' => true,
                    'data' => $this->courseService->where_without_assessment()
                ]);
            }
            else {
                return response()->json([
                    'status' => true,
                    'data' => $this->courseService->with_file()
                ]);
            }
        
        }
    }

    // 2) POST — create
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'crs_title'         => 'required|string|max:255',
                'crs_code'          => 'required|string|max:255',
                'crs_cat_id'        => 'required|integer',
                'crs_description'   => 'required|string',
                'crs_thumbnail'     => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
                'crs_type'          => 'required|string|max:255',
                'crs_price'         => 'required|numeric|min:0',
                'crs_duration'      => 'required|integer',
                'crs_status'        => 'required|string',
                'crs_isAssessment'  => 'required|integer',
                'crs_isPublish'     => 'required|integer',
            ]);
            
            // Upload file to storage/app/public/Thumbnail
            $validated['crs_thumbnail'] = $request->file('crs_thumbnail')->store('Thumbnail', 'public');

            // b. Create data for 'crs_code'
            $letters = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2));
            $number = random_int(100000, 999999);
            $validated['crs_code'] = $letters . $number;
            
            // Send to service
            $course = $this->courseService->create($validated);

            return response()->json([
                'status' => true,
                'data' => $course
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
            'crs_title'         => 'required|string|max:255',
            'crs_cat_id'        => 'required|integer',
            'crs_description'   => 'required|string',
            'crs_thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'crs_type'          => 'required|string|max:255',
            'crs_price'         => 'required|numeric',
            'crs_duration'      => 'required|integer',
            'crs_status'        => 'required|string',
            'crs_isAssessment'  => 'required|integer',
            'crs_isPublish'     => 'required|integer',
        ]);

        // Check if user uploaded a new course
        if ($request->hasFile('crs_thumbnail')) {

            // Get existing file
            $existingFile = $this->courseService->find($id);

            // Delete old file
            if ($existingFile->crs_thumbnail && Storage::disk('public')->exists($existingFile->crs_thumbnail)) {
                Storage::disk('public')->delete($existingFile->crs_thumbnail);
            }

            // Upload new file
            $validated['crs_thumbnail'] = $request->file('crs_thumbnail')->store('Thumbnail', 'public');
        }

        $course = $this->courseService->update($id, $validated);

        return response()->json([
            'status' => true,
            'data' => $course
        ]);
    }

    // 4) DELETE — delete
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            // 1. delete course
            $this->courseService->delete($id);

            // 2. delete file related to this 'course'
            $this->fileService->delete_by_course($id);

            // 3. delete assessment related to this 'course'
            $asmId = $this->assessmentService->delete_by_course($id);

            // 4. delete question related to this 'assessment'
            $this->questionService->delete_by_assessment($asmId);

            return response()->json([
                'message' => 'Course deleted successfully'
            ]);
        });
    }
}