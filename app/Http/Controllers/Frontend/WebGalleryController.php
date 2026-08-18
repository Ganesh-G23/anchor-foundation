<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Exceptions\ApiStatusZeroException;

class WebGalleryController extends Controller
{
    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $search = $request->input('search');

            $query = Gallery::select('id', 'title', 'short_description')
                ->with(['primaryImage', 'images' => function($q) {
                    $q->orderBy('is_primary', 'desc')->limit(1);
                }])
                ->where('status', 1)
                ->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%')
                        ->orWhere('short_description', 'like', '%' . $search . '%');
                });
            }

            $total = $query->count();
            $galleries = $query->offset($offset)->limit($perPage)->get();

            // Add thumbnail to each gallery
            $galleries->each(function ($gallery) {
                // Get primary image or first image as fallback
                $thumbnailImage = $gallery->primaryImage;
                if (!$thumbnailImage && $gallery->images->isNotEmpty()) {
                    $thumbnailImage = $gallery->images->first();
                }
                $gallery->thumbnail_image = $thumbnailImage ? $thumbnailImage->thumbnail_path : null;
            });

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'list' => $galleries,
            ];

            return response()->json($this->response);
        });
    }

    public function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $gallery = Gallery::with('images')
                ->where('status', 1)
                ->find($id);

            if (!$gallery) {
                throw new ApiStatusZeroException('Gallery not found');
            }

            $this->response['data'] = $gallery;
            return response()->json($this->response);
        });
    }
}
