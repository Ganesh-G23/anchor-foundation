<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MarketingExpense;
use App\Exceptions\ApiStatusZeroException;

class MarketingExpenseController extends Controller
{
    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $search = $request->input('search');
            $causeId = $request->input('cause_id');

            $query = MarketingExpense::with('causeApplication', 'paymentType')->where('donation_id', $causeId)->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('remark', 'like', '%' . $search . '%');
                });
            }

            if ($causeId) {
                $query->where('donation_id', $causeId);
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $expenses = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'cause_id' => $causeId,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $expenses,
            ];

            $this->response['data'] = $data;

            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $settlement = MarketingExpense::with('causeApplication', 'paymentType')->find($id);
            if (!$settlement) {
                throw new ApiStatusZeroException('CauseExpense not found');
            }
            $this->response['data'] = $settlement;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'amount' => 'required',
                'donation_id' => 'required|exists:cause_applications,id',
                'payment_type_id' => 'required',
                'payment_reference_no' => 'required_unless:payment_type_id,2',
            ]);

            $id = $request->input('id');
            $isUpdate = false;

            if ($id) {
                $expense = MarketingExpense::find($id);
                if (!$expense) {
                    throw new ApiStatusZeroException('Marketing expense not found');
                }
                $isUpdate = true;
            } else {
                $expense = new MarketingExpense();
            }

            $expense->title = $request->title;
            $expense->amount = $request->amount;
            $expense->donation_type_id = 1;
            $expense->payment_type_id = $request->payment_type_id;
            $expense->payment_reference_no = $request->payment_reference_no;
            $expense->donation_id = $request->donation_id;
            $expense->date = $request->date;
            $expense->remark = $request->remark;

            $attachments = $request->attachments ?? [];
            $attachmentNames = [];

            // Process attachments
            if ($attachments && is_array($attachments) && count($attachments) > 0) {
                foreach ($attachments as $attachment) {
                    if ($attachment && !empty($attachment)) {
                        // Check if attachment already exists (not in temp folder)
                        if (strpos($attachment, 'uploads/marketing_expenses/') === false) {
                            // New attachment from temp folder - move it
                            $moveRes = moveImage('uploads/temp', 'uploads/marketing_expenses', $attachment);
                            if (!$moveRes['success']) {
                                throw new ApiStatusZeroException($moveRes['error']);
                            }
                        }
                        $attachmentNames[] = $attachment;
                    }
                }
            } elseif ($isUpdate) {
                // If updating and no attachments provided, keep existing attachments
                $attachmentNames = $expense->attachments ?? [];
            }

            $expense->attachments = $attachmentNames;
            $expense->save();

            $this->response['msg'] = $isUpdate ? 'Marketing expense updated successfully' : 'Marketing expense saved successfully';
            $this->response['data'] = $expense;
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $expense = MarketingExpense::find($id);
            if (!$expense) {
                throw new ApiStatusZeroException('Marketing expense not found');
            }
            $expense->delete();

            $this->response['msg'] = 'Marketing expense deleted successfully';
            $this->response['data'] = $expense;
            return response()->json($this->response);
        });
    }
}
