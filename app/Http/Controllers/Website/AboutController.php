<?php

namespace App\Http\Controllers\Website;

class AboutController extends BaseWebsiteController
{
    public function index()
    {
        $data = $this->dataOrEmpty($this->api->get('about-us'));

        return view('website.about-us', [
            'pageTitle' => 'About Us',
            'navActive' => 'about',
            'footerClass' => 'inner-footer',
            'aboutus' => $data['aboutus'] ?? [],
        ]);
    }

    public function founder()
    {
        $response = $this->api->get('founder');
        $data = $this->dataOrEmpty($response);
        $founder = is_array($data) && array_is_list($data) ? ($data[0] ?? []) : $data;

        if (empty($response['success']) || empty($founder)) {
            abort(404);
        }

        return view('website.founder', [
            'pageTitle' => 'Founder Message',
            'navActive' => 'about',
            'footerClass' => 'inner-footer',
            'founder' => is_array($founder) ? $founder : [],
        ]);
    }

    public function members()
    {
        $data = $this->dataOrEmpty($this->api->get('members'));

        return view('website.members', [
            'pageTitle' => 'Executive Board Members',
            'navActive' => 'about',
            'footerClass' => 'inner-footer',
            'members' => website_get_list($data),
        ]);
    }

    public function testimonials()
    {
        $data = $this->dataOrEmpty($this->api->get('testimonial/list'));

        return view('website.testimonials', [
            'pageTitle' => 'Testimonials',
            'navActive' => 'about',
            'footerClass' => 'inner-footer',
            'testimonials' => website_get_list($data),
        ]);
    }
}
