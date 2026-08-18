<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class NewsletterController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/newsletter', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->listRows($apiResponse);

        return view('admin.newsletter.list', array_merge($this->pageData('Newsletter Subscribers', 'cms', 'newsletter'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
            'filters' => ['search' => $request->get('search', '')],
        ]));
    }

    public function delete($id)
    {
        return $this->jsonFromApi(
            $this->api->delete('/newsletter/' . $id),
            url('admin/newsletter/list'),
            'Deleted successfully.'
        );
    }
}
