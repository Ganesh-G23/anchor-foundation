<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OurInitiative;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Validation\ValidationException;

class OurInitiativeController extends Controller
{
    function ourinitiativesList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $search = $request->input('search', '');
            $status = $request->input('status');
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $ourinitiative = OurInitiative::orderBy('created_at', 'desc');
            if ($search) {
                $ourinitiative->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('short_description', 'like', '%' . $search . '%');
                    $query->orWhere('long_description', 'like', '%' . $search . '%');
                });
            }

            if ($request->filled('status')) {
                $ourinitiative->where('status', $status);
            }

            $numRows = $ourinitiative->count();
            $totalPages = ceil($numRows / $perPage);
            $blogs = $ourinitiative->offset($offset)->limit($perPage)->get();
            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $blogs,
            ];
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function ourinitiativesSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'image' => 'required',
                'status' => 'required|in:0,1',
                'initiative_status' => 'required|in:1,2',
            ]);

            $id = $request->id;
            if ($id) {
                $ourinitiative = OurInitiative::find($id);
                if (!$ourinitiative) {
                    throw new ApiStatusZeroException('OurInitiative not found');
                }
            } else {
                $ourinitiative = new OurInitiative();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/ourinitiatives', 'initiative');
                if (!$moveRes['success']) {
                    throw ValidationException::withMessages([
                        'image' => [$moveRes['error']],
                    ]);
                }
                $ourinitiative->image = $image;
            }

            if ($request->has('images')) {
                $images = $request->images ?? [];
                if (is_array($images) && count($images) > 0) {
                    $imageNames = [];
                    foreach ($images as $galleryImage) {
                        $moveRes = resizeAndMoveImage($galleryImage, 'uploads/ourinitiatives', 'initiative');
                        if (!$moveRes['success']) {
                            throw ValidationException::withMessages([
                                'images.*' => [$moveRes['error']],
                            ]);
                        }
                        $imageNames[] = $galleryImage;
                    }
                    $ourinitiative->images = $imageNames;
                } else {
                    $ourinitiative->images = [];
                }
            }

            $ourinitiative->fill([
                'title' => $request->title,
                'slug' => createSlug('our_initiatives', $request->title, $id),
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
                'status' => (int) $request->status,
                'initiative_status' => (int) $request->input('initiative_status'),
                'seo_title' => $request->seo_title,
                'seo_description' => $request->seo_description,
                'seo_keywords' => $request->seo_keywords,
            ]);
            $ourinitiative->save();

            $this->response['msg'] = 'OurInitiative saved successfully';
            return response()->json($this->response);
        });
    }

    function getourinitiatives(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $ourinitiative = OurInitiative::with('donations','donationutilizations')->where('id', $id)->first();

            if (!$ourinitiative) {
                throw new ApiStatusZeroException('Our Initiative not found!');
            }

            $ourinitiative->total_utilization_amount = $ourinitiative->donationutilizations->sum('amount');

            $this->response['data'] = $ourinitiative;
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $ourinitiative = OurInitiative::find($id);
            if (!$ourinitiative) {
                throw new ApiStatusZeroException('Our Initiative not found');
            }
            $ourinitiative->delete();
            $this->response['msg'] = 'Our Initiative deleted successfully';
            return response()->json($this->response);
        });
    }

    function initiativeOverview(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $ourinitiative = OurInitiative::select('id', 'title', 'raised_amount', 'utilized_amount', 'remaining_amount', 'created_at')->find($id);
            if (!$ourinitiative) {
                throw new ApiStatusZeroException('Our initiative not found');
            }
            $recentDonations = $ourinitiative->donations()->where('donation_type_id', 2)->orderBy('created_at', 'desc')->limit(5)->get();

            $this->response['data'] = [
                'our_initiative' => $ourinitiative,
                'recent_donations' => $recentDonations,
            ];
            return response()->json($this->response);
        });
    }
}
