<?php

namespace App\Http\Controllers\Website;

use Illuminate\Http\Request;

class GalleryController extends BaseWebsiteController
{
    public function index(Request $request)
    {
        $data = $this->dataOrEmpty($this->api->get('galleries', [
            'page' => $request->query('page', 1),
        ]));

        return view('website.gallery', [
            'pageTitle' => 'Gallery',
            'navActive' => 'gallery',
            'footerClass' => 'inner-footer',
            'items' => website_get_list($data['list'] ?? $data),
        ]);
    }
}
