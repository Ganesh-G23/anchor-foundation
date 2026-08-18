<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CauseUtilization;
use App\Exceptions\ApiStatusZeroException;

class CauseUtilizationController extends Controller
{
    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'cause_id' => 'required|exists:cause_applications,id',
                'amount' => 'required|numeric|min:0',
                'utilization_date' => 'required|date',
                'description' => 'required|string',
                'attachments' => 'required|array',
                'payment_type' => 'required|integer',
                'payment_reference_no' => 'required_unless:payment_type,2',
            ]);

            $id = $request->id;
            if ($id) {
                $causeUtilization = CauseUtilization::find($id);
                if (!$causeUtilization) {
                    throw new ApiStatusZeroException('Cause application not found');
                }
            } else {
                $causeUtilization = new CauseUtilization();
            }

            $attachments = $request->attachments;
            if ($attachments && is_array($attachments)) {
                $attachmentNames = [];
                foreach ($attachments as $attachment) {
                    $moveRes = moveImage('uploads/temp', 'uploads/cause_utilizations', $attachment);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }
                    $attachmentNames[] = $attachment;
                }
                $causeUtilization->attachments = $attachmentNames;
            }

            $causeUtilization->cause_id = $request->cause_id;
            $causeUtilization->amount = $request->amount;
            $causeUtilization->utilization_date = $request->utilization_date;
            $causeUtilization->description = $request->description;
            $causeUtilization->payment_type = $request->payment_type;
            $causeUtilization->payment_reference_no = $request->payment_reference_no;
            $causeUtilization->save();

            $this->response['data'] = $causeUtilization;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $causeUtilization = CauseUtilization::find($id);
            if (!$causeUtilization) {
                throw new ApiStatusZeroException('Cause utilization not found');
            }

            $this->response['data'] = $causeUtilization;
            return response()->json($this->response);
        });
    }

    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');
            $offset = ($page - 1) * $perPage;

            $query = CauseUtilization::with(['cause'])
                ->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

}
