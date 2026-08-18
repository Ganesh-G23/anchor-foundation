<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Orders;
use App\Exceptions\ApiStatusZeroException;

class OrderController extends Controller
{
    public function Transaction(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = max(1, (int) $request->input('page', 1));
            $donation_id = $request->input('donation_id');
            $donation_type_id = $request->input('donation_type_id');
            $order_type = $request->input('order_type');
            $search = $request->input('search', '');
            $payment_status = $request->input('payment_status');
            $perPage = max(50, (int) $request->input('per_page', 12));
            $offset = ($page - 1) * $perPage;

            $query = Orders::with('donation')
                ->select(['id', 'order_number', 'order_type', 'donation_type_id', 'donation_id', 'transaction_id', 'donor_name', 'payment_status', 'donor_email', 'donor_contact', 'donation_amount', 'total_amount', 'is_anonymous', 'created_at'])
                ->orderBy('created_at', 'desc');

            if ($donation_type_id) {
                $query->where('donation_type_id', $donation_type_id);
            }

            if ($order_type) {
                $query->where('order_type', $order_type);
            }

            if ($donation_id) {
                $query->where('donation_id', $donation_id);
            }

            if ($payment_status !== null && $payment_status !== '') {
                $query->where('payment_status', $payment_status);
            }

            if ($search) {
                $query->where(function ($q) use ($search, $donation_type_id) {
                    $q->where('order_number', 'like', '%' . $search . '%')
                        ->orWhere('transaction_id', 'like', '%' . $search . '%')
                        ->orWhere('donor_name', 'like', '%' . $search . '%')
                        ->orWhere('donor_email', 'like', '%' . $search . '%')
                        ->orWhere('donor_contact', 'like', '%' . $search . '%');

                    if (!$donation_type_id || $donation_type_id == 2) {
                        $q->orWhereHas('initiative', function ($subQuery) use ($search) {
                            $subQuery
                                ->where('title', 'like', '%' . $search . '%')
                                ->orWhere('short_description', 'like', '%' . $search . '%')
                                ->orWhere('long_description', 'like', '%' . $search . '%');
                        });
                    }
                });
            }

            $numRows = $query->count();

            $totalPages = ceil($numRows / $perPage);
            $donations = $query->offset($offset)->limit($perPage)->get();

            // Clean up relationships based on donation_type
            // $donations->each(function ($donation) {
            //     if ($donation->donation_type_id == 1) {
            //         $donation->unsetRelation('initiative');
            //     } elseif ($donation->donation_type_id == 2) {
            //         $donation->unsetRelation('causeApplication');
            //     }
            // });

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $donations,
                'donation_id' => $donation_id,
                'donation_type_id' => $donation_type_id,
                'order_type' => $order_type,
                'search' => $search,
                'payment_status' => $payment_status,
            ];

            $this->response['data'] = $data;

            return response()->json($this->response);
        });
    }

    public function getTransaction(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $transaction = Orders::with(['initiative', 'donation'])->find($id);

            if (!$transaction) {
                throw new ApiStatusZeroException('Transaction not found');
            }

            $this->response['data'] = $transaction;
            return response()->json($this->response);
        });
    }
}
