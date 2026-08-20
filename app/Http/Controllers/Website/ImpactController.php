<?php

namespace App\Http\Controllers\Website;

class ImpactController extends BaseWebsiteController
{
    public function index()
    {
        $data = $this->dataOrEmpty($this->api->get('impact/list'));
        $impacts = $data['impact']['list'] ?? [];

        return view('website.impact', [
            'pageTitle' => 'Our Impact',
            'navActive' => 'impact',
            'footerClass' => 'inner-footer',
            'impacts' => is_array($impacts) ? $impacts : [],
        ]);
    }

    public function show(int $id)
    {
        $data = $this->requireData($this->api->get('impact/detail/' . $id), 'impact');
        $impact = $data['impact'] ?? [];

        if (!is_array($impact) || empty($impact['id']) || (string) ($impact['is_published'] ?? '0') !== '1') {
            abort(404);
        }

        return view('website.impact-details', [
            'pageTitle' => $impact['title'] ?? 'Impact Details',
            'navActive' => 'impact',
            'footerClass' => 'inner-footer',
            'impact' => $impact,
            'beforeImages' => website_normalize_images($impact['before_images_path'] ?? []),
            'afterImages' => website_normalize_images($impact['after_images_path'] ?? []),
        ]);
    }
}
