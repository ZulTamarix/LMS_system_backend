<?php

namespace App\Services;

use App\Models\Course\Category;
use App\Models\Course\Course;

class CategoryService
{
    // 1) GET — fetch all
    public function getAll()
    {
        return Category::get();
    }

    // 2) POST — create
    public function create(array $data)
    {
        return Category::create($data);
    }

    // 3) PUT — update
    public function update(string $id, array $data)
    {
        $category = Category::findOrFail($id);

        $category->update($data);

        return $category;
    }

    // 4) DELETE — delete
    public function delete(string $id)
    {
        $category = Category::findOrFail($id);

        // Check whether any course is using this category
        if (Course::where('crs_cat_id', $id)->exists()) {
            return false;
        }

        return $category->delete();
    }
}