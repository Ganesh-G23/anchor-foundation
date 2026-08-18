<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class ContactEnquiryController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/contact-enquiry/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->listRows($apiResponse);
        $pagination = $data;
        if (! isset($pagination['total']) && isset($pagination['num_row'])) {
            $pagination['total'] = $pagination['num_row'];
        }
        if (! isset($pagination['per_page'])) {
            $pagination['per_page'] = (int) $request->get('per_page', 50);
        }
        if (! isset($pagination['page'])) {
            $pagination['page'] = (int) $request->get('page', 1);
        }

        return view('admin.cms.contact_enquiry.list', array_merge($this->pageData('Contact Enquiries', 'cms', 'contact-enquiry'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $pagination,
            'filters' => [
                'search' => $request->get('search', ''),
            ],
        ]));
    }

    public function view(Request $request)
    {
        $apiResponse = $this->api->get('/contact-enquiry/get', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.cms.contact_enquiry.view', array_merge($this->pageData('Contact Enquiry Details', 'cms', 'contact-enquiry'), [
            'details' => (object) (is_array($data) ? $data : []),
        ]));
    }
}
