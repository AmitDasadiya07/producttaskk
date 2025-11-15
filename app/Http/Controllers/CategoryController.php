<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // List all categories with optional pagination
    public function index(Request $request)
    {
        $query = Category::query();

        // Optional filter by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->per_page ?? 10; // Default 10
        $categories = $query->paginate($perPage);

        return CategoryResource::collection($categories);
    }

    // Store new category
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Category created successfully',
            'data' => new CategoryResource($category)
        ], 201);
    }

    // Show single category
    public function show(Category $category)
    {
        return response()->json([
            'status' => true,
            'data' => new CategoryResource($category)
        ]);
    }

    // Update category
    public function update(StoreCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully',
            'data' => new CategoryResource($category) // wrap resource inside "data"
        ]);
    }


    // Soft delete category
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}
