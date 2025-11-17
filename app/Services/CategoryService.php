<?php

namespace App\Services;
use App\Models\Category;

class CategoryService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }
    public function getAll()
    {
        return Category::all();
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update($id, array $data)
    {
        $category = Category::find($id);

        if (!$category) {
            return null;
        }

        $category->update($data);
        return $category;
    }

    public function delete($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return false;
        }

        $category->delete();
        return true;
    }
}
