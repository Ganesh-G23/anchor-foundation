<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ManageOtherCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ManageOtherCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $categories = ManageOtherCategory::all();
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

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:manage_other_categories,name',
            'alias' => 'required|string|max:255|unique:manage_other_categories,alias',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'textcolor' => 'nullable|string|max:255',
            'bgcolor' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 400);
        }

        try {
            $categoryData = $request->only(['name', 'alias', 'textcolor', 'bgcolor', 'seo_title', 'seo_description', 'seo_keywords']);

            // Handle icon upload
            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
                $filePath = 'uploads/othercategory/icon/' . $fileName;
                $file->move(public_path('uploads/othercategory/icon'), $fileName);
                $categoryData['icon'] = $filePath;
            }

            $category = ManageOtherCategory::create($categoryData);

            return response()->json([
                'success' => true,
                'message' => 'Category added successfully',
                'other_category' => $category
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255|unique:manage_other_categories,name,' . $id,
            'alias' => 'sometimes|required|string|max:255|unique:manage_other_categories,alias,' . $id,
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'textcolor' => 'nullable|string|max:255',
            'bgcolor' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 400);
        }

        try {
            $category = ManageOtherCategory::findOrFail($id);
            $categoryData = $request->only(['name', 'alias', 'textcolor', 'bgcolor', 'seo_title', 'seo_description', 'seo_keywords']);

            // Handle icon update
            if ($request->hasFile('icon')) {
                // Delete old icon if exists
                if ($category->icon && file_exists(public_path($category->icon))) {
                    unlink(public_path($category->icon));
                }

                $file = $request->file('icon');
                $fileName = time() . '_' . Str::slug($request->name ?? $category->name) . '.' . $file->getClientOriginalExtension();
                $filePath = 'uploads/othercategory/icon/' . $fileName;
                $file->move(public_path('uploads/othercategory/icon'), $fileName);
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

    /**
     * Remove the specified category.
     */
    public function destroy($id)
    {
        try {
            $category = ManageOtherCategory::findOrFail($id);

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
