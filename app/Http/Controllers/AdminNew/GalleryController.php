<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $search = $request->input('search');
            $status = $request->input('status');

            $query = Gallery::with('images')->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%')
                        ->orWhere('short_description', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $totalPages = (int) ceil($numRows / $perPage);
            $galleries = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $galleries,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    public function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $gallery = Gallery::with('images')->find($id);
            if (!$gallery) {
                throw new ApiStatusZeroException('Gallery not found');
            }

            $this->response['data'] = $gallery;
            return response()->json($this->response);
        });
    }

    public function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required|string|max:255',
                'short_description' => 'nullable|string',
                'status' => 'required|in:0,1',
                'images' => 'required|array|min:1',
                'images.*.id' => 'nullable|integer',
                'images.*.image' => 'required|string',
                'images.*.short_description' => 'nullable|string',
                'images.*.is_primary' => 'nullable|in:0,1',
            ]);

            DB::beginTransaction();

            try {
                $id = $request->id;
                if ($id) {
                    $gallery = Gallery::find($id);
                    if (!$gallery) {
                        throw new ApiStatusZeroException('Gallery not found');
                    }
                } else {
                    $gallery = new Gallery();
                }

                $gallery->title = $request->title;
                $gallery->short_description = $request->short_description;
                $gallery->status = $request->status;
                $gallery->save();

                // Handle images
                if ($request->has('images') && is_array($request->images)) {
                    $submittedImageIds = [];
                    $hasPrimary = false;
                    $userExplicitlySetPrimary = false;
                    
                    // First pass: collect all is_primary values to check if user explicitly set any
                    foreach ($request->images as $imageData) {
                        $isPrimaryValue = $imageData['is_primary'] ?? null;
                        if ($isPrimaryValue !== null && $isPrimaryValue !== '') {
                            $userExplicitlySetPrimary = true;
                            if ((int)$isPrimaryValue == 1) {
                                $hasPrimary = true;
                            }
                        }
                    }
                    
                    // If user explicitly set values but no primary, respect that (don't auto-set)
                    $shouldAutoSetPrimary = !$userExplicitlySetPrimary;
                    $hasPrimary = false; // Reset for second pass
                    
                    foreach ($request->images as $imageData) {
                        $imageId = $imageData['id'] ?? null;
                        $imageName = $imageData['image'] ?? null;
                        
                        if (!$imageName) {
                            continue;
                        }

                        // Check if updating existing image or creating new one
                        if ($imageId) {
                            $galleryImage = GalleryImage::find($imageId);
                            
                            if (!$galleryImage) {
                                throw new ApiStatusZeroException('Gallery image with ID ' . $imageId . ' not found');
                            }
                            
                            // If image belongs to a different gallery, update it to current gallery
                            if ($galleryImage->gallery_id != $gallery->id) {
                                $galleryImage->gallery_id = $gallery->id;
                            }
                            
                            // Only move image if it's a new file (from temp folder)
                            // Check if image name changed or if it exists in temp folder
                            if ($galleryImage->image !== $imageName) {
                                $moveRes = resizeAndMoveImage($imageName, 'uploads/galleries', 'gallery');
                                if (!$moveRes['success']) {
                                    throw new ApiStatusZeroException($moveRes['error']);
                                }
                                $galleryImage->image = $imageName;
                            }
                            
                            $submittedImageIds[] = $imageId;
                        } else {
                            // Create new image
                            $moveRes = resizeAndMoveImage($imageName, 'uploads/galleries', 'gallery');
                            if (!$moveRes['success']) {
                                throw new ApiStatusZeroException($moveRes['error']);
                            }
                            
                            $galleryImage = new GalleryImage();
                            $galleryImage->gallery_id = $gallery->id;
                            $galleryImage->image = $imageName;
                        }

                        // Update image properties
                        $galleryImage->short_description = $imageData['short_description'] ?? null;
                        
                        // Store is_primary exactly as provided in request
                        $isPrimaryValue = $imageData['is_primary'] ?? null;
                        if ($isPrimaryValue === null || $isPrimaryValue === '') {
                            // If not provided, default to 0
                            $galleryImage->is_primary = 0;
                        } else {
                            // Convert string "0"/"1" to integer and store exactly as provided
                            $galleryImage->is_primary = (int)$isPrimaryValue;
                        }

                        // Ensure only one primary image (if multiple are set to 1, keep first one)
                        if ($galleryImage->is_primary == 1) {
                            if ($hasPrimary) {
                                // Already have a primary, set this one to 0
                                $galleryImage->is_primary = 0;
                            } else {
                                // This is the first primary image
                                $hasPrimary = true;
                            }
                        }

                        $galleryImage->save();
                        
                        // Track the ID if it's a new image
                        if (!$imageId) {
                            $submittedImageIds[] = $galleryImage->id;
                        }
                    }

                    // Delete images that are not in the submitted list
                    if ($id && !empty($submittedImageIds)) {
                        GalleryImage::where('gallery_id', $gallery->id)
                            ->whereNotIn('id', $submittedImageIds)
                            ->delete();
                    }

                    // Only auto-set primary if user didn't explicitly set any is_primary values
                    if (!$hasPrimary && $shouldAutoSetPrimary) {
                        $firstImage = GalleryImage::where('gallery_id', $gallery->id)->first();
                        if ($firstImage) {
                            $firstImage->is_primary = 1;
                            $firstImage->save();
                        }
                    }
                }

                DB::commit();

                $gallery->load('images');
                $this->response['msg'] = $id ? 'Gallery updated successfully' : 'Gallery created successfully';
                $this->response['data'] = $gallery;
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                throw new ApiStatusZeroException('Failed to save gallery: ' . $e->getMessage());
            }
        });
    }

    public function destroy(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $gallery = Gallery::find($id);
            if (!$gallery) {
                throw new ApiStatusZeroException('Gallery not found');
            }

            DB::beginTransaction();

            try {
                // Delete all gallery images
                GalleryImage::where('gallery_id', $gallery->id)->delete();
                
                // Delete gallery
                $gallery->delete();

                DB::commit();

                $this->response['msg'] = 'Gallery deleted successfully';
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                throw new ApiStatusZeroException('Failed to delete gallery: ' . $e->getMessage());
            }
        });
    }
}
