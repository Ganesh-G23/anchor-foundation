<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdditionalDonation;
use App\Exceptions\ApiStatusZeroException;

class AdditionalDonationController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = AdditionalDonation::orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null) {
                $query->where('status', $status);
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $additionalDonation = AdditionalDonation::find($id);
            if (!$additionalDonation) {
                throw new ApiStatusZeroException('Additional donation not found');
            }

            $this->response['data'] = $additionalDonation;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required|max:255',
                'title' => 'required|max:255',
                'description' => 'nullable',
                'youtube_url' => 'nullable',
                'additional_information' => 'nullable|array',
                'amount_list' => 'nullable|array',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $additionalDonation = AdditionalDonation::find($id);
                if (!$additionalDonation) {
                    throw new ApiStatusZeroException('Additional donation not found');
                }
            } else {
                $additionalDonation = new AdditionalDonation();
            }

            $additionalDonation->name = $request->name;
            $additionalDonation->title = $request->title;
            $additionalDonation->description = $request->description;
            $additionalDonation->youtube_url = $request->youtube_url;
            $additionalDonation->additional_information = $request->additional_information ?? [];
            $additionalDonation->amount_list = $request->amount_list ?? [];
            $additionalDonation->status = $request->status;
            $additionalDonation->save();

            $this->response['msg'] = 'Additional donation saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $additionalDonation = AdditionalDonation::find($id);
            if (!$additionalDonation) {
                throw new ApiStatusZeroException('Additional donation not found');
            }
            $additionalDonation->delete();
            $this->response['msg'] = 'Additional donation deleted successfully';
            return response()->json($this->response);
        });
    }
}
