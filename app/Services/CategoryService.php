<?php
namespace App\Services;

use App\Models\Category;
use App\Interfaces\CategoryServiceInterface;

class CategoryService implements CategoryServiceInterface
{
    public function getAllCategories()
    {
        return Category::orderBy('id','desc')->get();
    }

    public function createCategory(array $data): Category
    {
        return Category::create($data);
    }

    public function getCategoryById(int $id): Category
    {
        return Category::findOrFail($id);
    }

    public function updateCategory(int $id, array $data): bool
    {
        $category = $this->getCategoryById($id);
        return $category->update($data);
    }

    public function deleteCategory(int $id): bool
    {
        $category = $this->getCategoryById($id);
        return $category->delete();
    }
}
