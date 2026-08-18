<?php

namespace App\Http\Controllers\AdminFrontend;

use Illuminate\Http\Request;

class TransactionController extends AdminFrontendController
{
    public function list(Request $request)
    {
        $apiResponse = $this->api->get('/transaction/list', $request->query());
        if ($redirect = $this->ensureAuthorized($apiResponse)) {
            return $redirect;
        }

        $data = $this->apiData($apiResponse, 'data', []);

        return view('admin.transaction.list', array_merge($this->pageData('Transaction', 'transaction', 'list'), [
            'rows' => $data['list'] ?? [],
            'pagination' => $data,
            'filters' => [
                'search' => $request->get('search', ''),
                'payment_status' => $request->get('payment_status', ''),
            ],
        ]));
    }
}
