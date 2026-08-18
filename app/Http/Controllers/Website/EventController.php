<?php

namespace App\Http\Controllers\Website;

use Illuminate\Http\Request;

class EventController extends BaseWebsiteController
{
    public function index(Request $request)
    {
        $data = $this->dataOrEmpty($this->api->get('event/list', [
            'page' => $request->query('page', 1),
        ]));

        return view('website.events', [
            'pageTitle' => 'Events',
            'navActive' => 'events',
            'footerClass' => 'inner-footer',
            'events' => website_get_list($data['list'] ?? $data),
        ]);
    }

    public function show(Request $request, string $slug)
    {
        $query = [];
        if ($request->filled('category_id')) {
            $query['category_id'] = $request->query('category_id');
        }

        $data = $this->requireData($this->api->get('event/' . $slug, $query), 'event');

        return view('website.event-details', [
            'pageTitle' => $data['event']['title'] ?? 'Event Details',
            'navActive' => 'events',
            'footerClass' => 'inner-footer',
            'event' => $data['event'],
        ]);
    }
}
