<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SeoSetting;
use Illuminate\Support\Facades\Validator;

class SeoSettingController extends Controller
{
    /**
     * Get SEO settings.
     */
    public function index()
    {
        // $seoSettings = SeoSetting::first();
        return response()->json(SeoSetting::all());
    }

        // Get SEO settings by page_slug
    public function show($slug) {
        $seo = SeoSetting::where('page_slug', $slug)->first();
        return response()->json($seo);
    }

    /**
     * Update SEO settings.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'page_slug' => 'required|string|unique:seo_settings,page_slug',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'og_title' => 'nullable|string',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|string',
        ]);

        $seo = SeoSetting::updateOrCreate(['page_slug' => $request->page_slug], $validatedData);
        return response()->json(['message' => 'SEO settings updated', 'data' => $seo]);
    }

    // Delete SEO settings
    public function destroy($slug) {
        $seo = SeoSetting::where('page_slug', $slug)->first();
        if ($seo) {
            $seo->delete();
            return response()->json(['message' => 'SEO settings deleted']);
        }
        return response()->json(['message' => 'SEO settings not found'], 404);
    }
}

