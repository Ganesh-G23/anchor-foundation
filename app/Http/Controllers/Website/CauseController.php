<?php

namespace App\Http\Controllers\Website;

use Illuminate\Http\Request;

class CauseController extends BaseWebsiteController
{
    public function index(Request $request)
    {
        $query = ['per_page' => 100];
        $categoryId = (int) $request->query('category_id', 0);

        if ($categoryId > 0) {
            $query['category_id'] = $categoryId;
        }

        $data = $this->dataOrEmpty($this->api->get('causes', $query));
        $causes = $data['list'] ?? [];
        $categories = $this->dataOrEmpty($this->api->get('common/cause-categories'));

        return view('website.causes', [
            'pageTitle' => 'All Causes',
            'navActive' => 'causes',
            'footerClass' => 'inner-footer',
            'causes' => is_array($causes) ? $causes : [],
            'categories' => is_array($categories) ? $categories : [],
            'selectedCategoryId' => $categoryId,
        ]);
    }

    public function show(string $slug)
    {
        $response = $this->api->get('causes/' . $slug);
        $cause = $this->dataOrEmpty($response);

        if (empty($response['success']) || empty($cause['id'])) {
            abort(404);
        }

        $target = website_cause_target_amount($cause);
        $raised = (float) ($cause['raised_amount'] ?? 0);
        $photos = website_normalize_images($cause['photos_path'] ?? []);

        return view('website.cause-details', [
            'pageTitle' => $cause['name'] ?? 'Cause Details',
            'navActive' => 'causes',
            'footerClass' => 'inner-footer',
            'cause' => $cause,
            'raised' => $raised,
            'target' => $target,
            'supporters' => $cause['donations_count'] ?? 0,
            'photos' => $photos,
        ]);
    }
}
