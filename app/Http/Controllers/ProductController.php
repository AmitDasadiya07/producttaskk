<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    // List all products with filters & pagination
    public function index(Request $request)
    {
        $query = Product::query();

        // Filters
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $perPage = $request->per_page ?? 10;
        $products = $query->paginate($perPage);

        return ProductResource::collection($products);
    }

    // Store new product
    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        // Image upload (optional)
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }

        $product = Product::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Product created successfully',
            'data' => new ProductResource($product)
        ], 201);
    }

    // Show single product
    public function show(Product $product)
    {
        return response()->json([
            'status' => true,
            'data' => new ProductResource($product)
        ]);
    }

    // Update product
    public function update(StoreProductRequest $request, Product $product)
    {
        
        $validated = $request->validated();

        // Image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }

        $product->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Product updated successfully',
            'data' => new ProductResource($product)
        ]);
    }

    // Soft delete product
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully'
        ]);
    }
}
