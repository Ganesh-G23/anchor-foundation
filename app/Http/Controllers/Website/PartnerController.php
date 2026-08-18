<?php

namespace App\Http\Controllers\Website;

class PartnerController extends BaseWebsiteController
{
    public function index()
    {
        $data = $this->dataOrEmpty($this->api->get('partner/list'));

        return view('website.partners', [
            'pageTitle' => 'Our Partners',
            'navActive' => 'partner',
            'footerClass' => 'inner-footer',
            'partners' => website_get_list($data),
        ]);
    }
}
