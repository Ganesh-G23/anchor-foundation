<?php

namespace App\Http\Controllers\Website;

class PageController extends BaseWebsiteController
{
    public function show(string $code, string $fallbackTitle)
    {
        $data = $this->dataOrEmpty($this->api->get('pages/get', ['code' => $code]));

        return view('website.cms-page', [
            'pageTitle' => $data['title'] ?? $fallbackTitle,
            'navActive' => '',
            'footerClass' => 'inner-footer',
            'fallbackTitle' => $fallbackTitle,
            'page' => $data,
        ]);
    }
}
