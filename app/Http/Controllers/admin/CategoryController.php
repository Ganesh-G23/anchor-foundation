<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categories;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    // Get all categories
    public function index()
    {
        try {
            $categories = Categories::with('parent')->get();
            return response()->json([
                'success' => true,
                'categories' => $categories
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Store a new category
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name',
            'alias' => 'required|string|max:255|unique:categories,alias',
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 400);
        }

        try {
            $categoryData = $request->only(['name', 'parent_id', 'alias', 'seo_title', 'seo_description']);

            // Handle icon upload
            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
                $filePath = 'uploads/category/icon/' . $fileName; // Public folder path
                $file->move(public_path('uploads/category/icon'), $fileName); // Move to public folder
                $categoryData['icon'] = $filePath;
            }

            $category = Categories::create($categoryData);

            return response()->json([
                'success' => true,
                'message' => 'Category added successfully',
                'category' => $category
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update an existing category
    public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'name' => 'sometimes|required|string|max:255|unique:categories,name,' . $id,
        'alias' => 'sometimes|required|string|max:255|unique:categories,alias,' . $id,
        'parent_id' => 'nullable|exists:categories,id',
        'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        'seo_title' => 'nullable|string|max:255',
        'seo_description' => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'message' => $validator->errors()->first()], 400);
    }

    try {
        $category = Categories::findOrFail($id);
        $categoryData = $request->only(['name', 'parent_id', 'alias', 'seo_title', 'seo_description']);

        // Handle icon update
        if ($request->hasFile('icon')) {
            // Delete old icon if exists
            if ($category->icon && file_exists(public_path($category->icon))) {
                unlink(public_path($category->icon));
            }

            $file = $request->file('icon');
            $fileName = time() . '_' . Str::slug($request->name ?? $category->name) . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/category/icon/' . $fileName;
            $file->move(public_path('uploads/category/icon'), $fileName);
            $categoryData['icon'] = $filePath;
        }

        $category->update($categoryData);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'category' => $category
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update category',
            'error' => $e->getMessage()
        ], 500);
    }
}


    // Delete a category
    public function destroy($id)
    {
        try {
            $category = Categories::findOrFail($id);

            // Delete icon file if exists
            if ($category->icon && file_exists(public_path($category->icon))) {
                unlink(public_path($category->icon));
            }

            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete category',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
