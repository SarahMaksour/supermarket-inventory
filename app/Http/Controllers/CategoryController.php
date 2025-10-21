<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Interfaces\CategoryServiceInterface;


class CategoryController extends Controller
{
   protected CategoryServiceInterface $categoryService;

public function __construct(CategoryServiceInterface $categoryService)
{
    $this->categoryService = $categoryService;
}
public function index()
    {
        $categories = $this->categoryService->getAllCategories();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $this->categoryService->createCategory($request->only('name','description'));
        return redirect()->route('category.index')->with('success','Category added successfully!');
    }

   public function edit(Category $category)
{
    return view('categories.edit', compact('category'));
}

public function update(Request $request, Category $category)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string'
    ]);

    $this->categoryService->updateCategory($category->id, $request->only('name','description'));

    return redirect()->route('category.index')->with('success','Category updated successfully!');
}

public function destroy(Category $category)
{
    $this->categoryService->deleteCategory($category->id);
    return redirect()->route('category.index')->with('success','Category deleted successfully!');
}
public function show(Category $category)
{
   
    return view('categories.show', compact('category'));

    
}

}
