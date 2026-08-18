<?php

namespace App\Http\Controllers\Website;

use Illuminate\Http\Request;

class ResourceController extends BaseWebsiteController
{
    public function index(Request $request)
    {
        $query = [];
        if ($request->filled('category_id')) {
            $query['category_id'] = $request->query('category_id');
        }

        $data = $this->dataOrEmpty($this->api->get('download/list', $query));
        $resources = website_get_list($data);

        return view('website.resources', [
            'pageTitle' => 'Resources',
            'navActive' => 'resources',
            'footerClass' => 'inner-footer',
            'resources' => $resources,
            'categoryName' => $resources[0]['download_category']['name'] ?? '',
        ]);
    }
}
