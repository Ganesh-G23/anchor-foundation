<?php

namespace App\Http\Controllers\Website;

class HomeController extends BaseWebsiteController
{
    public function index()
    {
        $data = $this->dataOrEmpty($this->api->get('home'));
        $banners = website_get_list($data['banners'] ?? []);
        $desktopBanners = array_values(array_filter($banners, function ($banner) {
            return ($banner['banner_type']['code'] ?? '') === 'DESKTOP_BANNER';
        }));
        $mobileBanners = array_values(array_filter($banners, function ($banner) {
            return ($banner['banner_type']['code'] ?? '') === 'MOBILE_BANNER';
        }));

        if (empty($desktopBanners)) {
            $desktopBanners = $banners;
        }
        if (empty($mobileBanners)) {
            $mobileBanners = $desktopBanners;
        }

        $events = website_get_list($data['events'] ?? []);
        $initiatives = website_get_list($data['initiatives'] ?? []);

        return view('website.home', [
            'pageTitle' => 'Home',
            'navActive' => 'home',
            'footerClass' => '',
            'desktopBanners' => $desktopBanners,
            'mobileBanners' => $mobileBanners,
            'testimonials' => website_get_list($data['testimonials'] ?? []),
            'partners' => website_get_list($data['partners'] ?? []),
            'featuredEvent' => $events[0] ?? [],
            'initiatives' => $initiatives,
        ]);
    }
}
