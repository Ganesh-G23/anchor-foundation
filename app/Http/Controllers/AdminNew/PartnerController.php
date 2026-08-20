<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Support\Facades\DB;

class PartnerController extends Controller
{
    function partnerList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $status = $request->input('status');
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $partner = Partner::orderBy('sequence', 'asc')->orderBy('id', 'asc');
            if ($request->filled('status')) {
                $partner->where('status', $status);
            }

            $numRows = $partner->count();
            $totalPages = ceil($numRows / $perPage);
            $partners = $partner->offset($offset)->limit($perPage)->get();
            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $partners,
            ];
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function partnerSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'logo' => 'required',
                'status' => 'required',
            ]);

            $id = $request->id;
            if ($id) {
                $partner = Partner::find($id);
                if (!$partner) {
                    throw new ApiStatusZeroException('Partner not found');
                }
            } else {
                $partner = new Partner();
            }

            $logo = $request->logo;
            if ($logo) {
                $moveRes = moveImage('uploads/temp', 'uploads/partners', $logo);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $partner->logo = $logo;
            }

            $partner->website_url = $request->website_url;
            $partner->alt_text = $request->alt_text;
            $partner->status = $request->status;

            if (!$id) {
                $partner->sequence = (Partner::max('sequence') ?? 0) + 1;
            }

            $partner->save();
            $this->response['msg'] = 'Partner saved successfully';  
            return response()->json($this->response);
        });
    }

    function getpartner(Request $request,$id)
    {
        return handleApiRequest(function () use ($id) {
            $partner = Partner::find($id);
            if (!$partner) {
                throw new ApiStatusZeroException('Partner not found!');
            }
            $this->response['data'] = $partner;
            return response()->json($this->response);
        });
    }

    function deletePartner(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $partner = Partner::find($id);
            if (!$partner) {
                throw new ApiStatusZeroException('Partner not found');
            }
            $partner->delete();
            $this->response['msg'] = 'Partner deleted successfully';
            return response()->json($this->response);
        });
    }

    public function organizePartner(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $sequenceData = $request->input('order');

            if (!is_array($sequenceData)) {
                throw new ApiStatusZeroException('Invalid order data');
            }

            foreach ($sequenceData as $index => $partnerId) {
                DB::table('partners')
                    ->where('id', $partnerId)
                    ->update([
                        'sequence' => $index + 1,
                    ]);
            }

            $this->response['msg'] = 'Partner reordered successfully';
            return response()->json($this->response);
        });
    }
}
