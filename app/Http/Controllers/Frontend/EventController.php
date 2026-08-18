<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;

            $query = Event::select('id', 'title', 'slug', 'location', 'short_desc', 'from_date', 'to_date', 'thumbnail_image', 'status')->where('status', 1)->orderBy('created_at', 'desc');

            $total = $query->count();
            $events = $query->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'list' => $events,
            ];

            return response()->json($this->response);
        });
    }

    function get(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $event = Event::with('categories', 'tags')
                ->where('slug', $slug)
                ->where('status', 1)
                ->first();

            if (!$event) throw new ApiStatusZeroException('Event not found');

            $relatedEvents = Event::with('categories', 'tags')
                ->where('status', 1)
                ->where('id', '!=', $event->id)
                ->whereHas('categories', function ($query) use ($event) {
                    $categoryIds = $event->categories->pluck('id')->toArray();
                    $query->whereIn('category_id', $categoryIds);
                })
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();

            $this->response['data']['event'] = $event;
            $this->response['data']['related_events'] = $relatedEvents;
            return response()->json($this->response);
        });
    }
}
