<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    // 1) GET — fetch all
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => $this->categoryService->getAll()
        ]);
    }

    // 2) POST — create
    public function store(Request $request)
    {
        Log::info($request);
        try {
            $validated = $request->validate([
                'cat_name'   => 'required|string',
            ]);

            // Send to service
            $category = $this->categoryService->create($validated);

            return response()->json([
                'status' => true,
                'data' => $category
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
            'cat_name'   => 'required|string',
        ]);
        $category = $this->categoryService->update($id, $validated);

        return response()->json($category);
    }

    // 4) DELETE — delete
    public function destroy(string $id)
    {
        $deleted = $this->categoryService->delete($id);

        if (!$deleted) {
            return response()->json([
                'isDeleted' => false,
                'message' => '❌ Cannot delete category because it is being used by one or more courses.'
            ], 422);
        }

        return response()->json([
            'isDeleted' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}