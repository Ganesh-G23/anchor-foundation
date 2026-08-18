<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ZakatRates;
use App\Exceptions\ApiStatusZeroException;

class ZakatRatesController extends Controller
{
    function save(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'rate' => 'required',
            ]);
            $id = $request->id;
            $title = $request->post('title');
            $rate = $request->post('rate');

            $zakatRates = ZakatRates::find($request->id);
            if (!$zakatRates) {
                $zakatRates = new ZakatRates();
            }
            $zakatRates->title = $title;
            $zakatRates->rate = $rate;
            $zakatRates->save();

            $this->response['msg'] = 'Zakat Rates Data Updated!';
            return response()->json($this->response);
        });
    }

    function get(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $zakatRates = ZakatRates::find($id);

            if (!$zakatRates) {
                throw new ApiStatusZeroException('Zakat Rates not found!');
            }

            $this->response['data'] = $zakatRates;
            return response()->json($this->response);
        });
    }

    function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $query = ZakatRates::orderBy('created_at', 'desc');
            $list = $query->get();
            $this->response['data'] = $list;
            return response()->json($this->response);
        });
    }
}
