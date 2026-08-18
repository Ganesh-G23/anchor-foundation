<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\Donation;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = Event::with(['categories', 'tags'])->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                    $query->orWhere('location', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $totalPages = ceil($numRows / $perPage);
            $events = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $events,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $event = Event::with(['categories', 'tags', 'donations'])->find($id);
            if (!$event) {
                throw new ApiStatusZeroException('Event not found');
            }

            $this->response['data'] = $event;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required|max:255',
                'location' => 'nullable|max:255',
                'venue' => 'nullable|max:255',
                'short_desc' => 'nullable',
                'description' => 'nullable',
                'from_date' => 'nullable|date',
                'to_date' => 'nullable|date|after_or_equal:from_date',
                'images' => 'nullable|array',
                'thumbnail_image' => $request->id ? 'nullable' : 'required',
                'category_ids' => 'required|array',
                'category_ids.*' => 'required|exists:event_categories,id',
                'tag_ids' => 'nullable|array',
                'tag_ids.*' => 'required|exists:event_tags,id',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $event = Event::find($id);
                if (!$event) {
                    throw new ApiStatusZeroException('Event not found');
                }
            } else {
                $event = new Event();
            }

            $thumbnailImage = $request->thumbnail_image;
            if ($thumbnailImage) {
                $moveRes = resizeAndMoveImage($thumbnailImage, 'uploads/events', 'event');
                if (!$moveRes['success']) {
                    throw ValidationException::withMessages([
                        'thumbnail_image' => [$moveRes['error']],
                    ]);
                }
                $event->thumbnail_image = $thumbnailImage;
            }

            $images = $request->images;
            if ($images && is_array($images)) {
                $imageNames = [];
                foreach ($images as $index => $image) {
                    $moveRes = resizeAndMoveImage($image, 'uploads/events', 'event');
                    if (!$moveRes['success']) {
                        throw ValidationException::withMessages([
                            "images.{$index}" => [$moveRes['error']],
                        ]);
                    }
                    $imageNames[] = $image;
                }
                $event->images = $imageNames;
            }

            $event->title = $request->title;
            $event->slug = createSlug('events', $request->title, $id);
            $event->location = $request->location;
            $event->venue = $request->venue;
            $event->short_desc = $request->short_desc;
            $event->description = $request->description;
            $event->from_date = $request->from_date;
            $event->to_date = $request->to_date;
            $event->status = $request->status;
            $event->seo_title = $request->seo_title;
            $event->seo_description = $request->seo_description;
            $event->seo_keywords = $request->seo_keywords;
            $event->save();

            $event->categories()->sync($request->category_ids);
            if ($request->tag_ids) {
                $event->tags()->sync($request->tag_ids);
            }

            $this->response['msg'] = 'Event saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $event = Event::find($id);
            if (!$event) {
                throw new ApiStatusZeroException('Event not found');
            }
            $event->delete();
            $this->response['msg'] = 'Event deleted successfully';
            return response()->json($this->response);
        });
    }

    function overview(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $totalAmount = Donation::where('donation_type_id', 4)->where('donation_id', $id)->sum('donation_amount');

            $this->response['data'] = [
                'total_amount' => $totalAmount,
            ];
            return response()->json($this->response);
        });
    }
}
