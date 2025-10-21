<?php
namespace App\Interfaces;

use App\Models\Category;

interface CategoryServiceInterface
{
    public function getAllCategories();
    public function createCategory(array $data): Category;
    public function getCategoryById(int $id): Category;
    public function updateCategory(int $id, array $data): bool;
    public function deleteCategory(int $id): bool;
}
