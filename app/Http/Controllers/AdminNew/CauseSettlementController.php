<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\CauseSettlement;
use App\Models\CauseApplication;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CauseSettlementController extends Controller
{
    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'payment_type_id' => 'required',
                'amount' => 'required|numeric|min:0',
                'cause_id' => 'required|exists:cause_applications,id',
            ]);

            DB::beginTransaction();

            try {
                $id = $request->id;
                $oldAmount = 0;
                $isUpdate = false;

                if ($id) {
                    $settlement = CauseSettlement::find($id);
                    if (!$settlement) {
                        throw new ApiStatusZeroException('CauseSettlement not found');
                    }
                    $oldAmount = $settlement->amount;
                    $isUpdate = true;
                } else {
                    $settlement = new CauseSettlement();
                }

                // Get cause first to validate commission constraint
                $cause = CauseApplication::find($request->cause_id);
                if (!$cause) {
                    throw new ApiStatusZeroException('Cause not found');
                }

                // Get commission percentage and total amount from cause record
                $commissionPercentage = $cause->commission_percentage ?? 0;
                if (empty($commissionPercentage)) {
                    throw new ApiStatusZeroException('Commission percentage not set for this cause');
                }

                $commissionPercentageFloat = floatval($commissionPercentage);
                $raisedAmount = $cause->raised_amount ?? 0;
                $totalAmount = $cause->amount ?? 0; // Total amount with commission added

                // Calculate commission amount and maximum settlable amount
                // If total_amount exists and includes commission: total_amount = raised_amount + commission
                // So: raised_amount = total_amount / (1 + commission_percentage/100)
                if ($totalAmount > 0) {
                    // Calculate raised_amount from total_amount (which includes commission)
                    // total_amount = raised_amount * (1 + commission_percentage/100)
                    $calculatedRaisedAmount = $totalAmount / (1 + $commissionPercentageFloat / 100);
                    $commissionAmount = $calculatedRaisedAmount * ($commissionPercentageFloat / 100);
                    // Max settlable = raised_amount (which is total_amount - commission)
                    $maxSettlableAmount = $calculatedRaisedAmount;
                    // Use calculated raised_amount for consistency
                    $raisedAmount = $calculatedRaisedAmount;
                } else {
                    // Fallback: calculate from raised_amount if total_amount not available
                    $commissionAmount = $raisedAmount * ($commissionPercentageFloat / 100);
                    $maxSettlableAmount = $raisedAmount - $commissionAmount;
                }

                // Initialize remaining_amount if null (for existing causes without settlements)
                if ($cause->remaining_amount === null) {
                    $cause->remaining_amount = $raisedAmount;
                    $cause->settled_amount = $cause->settled_amount ?? 0;
                    $cause->save();
                }

                // Calculate current settled amount (before this settlement)
                $currentSettledAmount = $cause->settled_amount ?? 0;

                if ($isUpdate) {
                    // For update: calculate what the new total settled amount would be
                    $newTotalSettledAmount = $currentSettledAmount - $oldAmount + $request->amount;

                    // Calculate difference for update
                    $amountDiff = $request->amount - $oldAmount;
                    $currentRemainingAmount = $cause->remaining_amount ?? $raisedAmount - $currentSettledAmount;
                    $newRemainingAmount = $currentRemainingAmount - $amountDiff;

                    // Validate that remaining_amount doesn't go negative (primary check)
                    if ($newRemainingAmount < 0) {
                        DB::rollBack();
                        throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update settlement. Available: ' . number_format($currentRemainingAmount, 2));
                    }

                    // Validate that new total settled amount doesn't exceed maximum settlable amount
                    // Use >= with small tolerance for floating point comparison
                    if ($newTotalSettledAmount > $maxSettlableAmount + 0.01) {
                        DB::rollBack();
                        throw new ApiStatusZeroException('Settlement amount exceeds maximum allowed. Maximum settlable amount (after ' . $commissionPercentage . '% commission): ' . number_format($maxSettlableAmount, 2) . '. Current settled: ' . number_format($currentSettledAmount, 2) . '. Maximum additional settlement: ' . number_format($maxSettlableAmount - ($currentSettledAmount - $oldAmount), 2));
                    }

                    $cause->increment('settled_amount', $amountDiff);
                    $cause->decrement('remaining_amount', $amountDiff);
                } else {
                    // For new settlement: calculate what the new total settled amount would be
                    $newTotalSettledAmount = $currentSettledAmount + $request->amount;

                    // Validate remaining_amount first (primary check - this is the actual available amount)
                    $currentRemainingAmount = $cause->remaining_amount ?? $raisedAmount - $currentSettledAmount;
                    if ($currentRemainingAmount < $request->amount) {
                        DB::rollBack();
                        throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add settlement. Available: ' . number_format($currentRemainingAmount, 2));
                    }

                    // Validate that new total settled amount doesn't exceed maximum settlable amount
                    // If remaining_amount is sufficient, allow it (remaining_amount is the actual constraint)
                    // Only check maxSettlableAmount if remaining_amount is insufficient
                    $tolerance = 0.01; // Small tolerance for floating point comparison
                    if ($newTotalSettledAmount > $maxSettlableAmount + $tolerance && $currentRemainingAmount < $request->amount - $tolerance) {
                        DB::rollBack();
                        throw new ApiStatusZeroException('Settlement amount exceeds maximum allowed. Maximum settlable amount (after ' . $commissionPercentage . '% commission): ' . number_format($maxSettlableAmount, 2) . '. Current settled: ' . number_format($currentSettledAmount, 2) . '. Maximum additional settlement: ' . number_format($maxSettlableAmount - $currentSettledAmount, 2));
                    }

                    $cause->increment('settled_amount', $request->amount);
                    $cause->decrement('remaining_amount', $request->amount);
                }

                if ($cause->settled_amount == $cause->amount) {
                    $cause->is_closed = 1;
                    $cause->save();
                }

                $settlement->utr_no = $request->utr_no;
                $settlement->transaction_date = $request->transaction_date ? Carbon::parse($request->transaction_date)->toDateString() : Carbon::now()->toDateString();
                $settlement->amount = $request->amount;
                $settlement->remark = $request->remark;
                $settlement->payment_type_id = $request->payment_type_id;
                $settlement->cause_id = $request->cause_id;
                $settlement->save();

                $cause->save();

                DB::commit();

                $this->response['msg'] = 'CauseSettlement saved successfully';
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                if ($e instanceof ApiStatusZeroException) {
                    throw $e;
                }
                throw new ApiStatusZeroException('Failed to save settlement: ' . $e->getMessage());
            }
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            DB::beginTransaction();

            try {
                $settlement = CauseSettlement::find($id);
                if (!$settlement) {
                    throw new ApiStatusZeroException('CauseSettlement not found');
                }

                $settlementAmount = $settlement->amount;
                $causeId = $settlement->cause_id;

                $settlement->delete();

                // Update cause amounts
                $cause = CauseApplication::find($causeId);
                if ($cause) {
                    $cause->decrement('settled_amount', $settlementAmount);
                    $cause->increment('remaining_amount', $settlementAmount);
                    $cause->save();
                }

                DB::commit();

                $this->response['msg'] = 'CauseSettlement deleted successfully';
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                if ($e instanceof ApiStatusZeroException) {
                    throw $e;
                }
                throw new ApiStatusZeroException('Failed to delete settlement: ' . $e->getMessage());
            }
        });
    }

    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $search = $request->input('search');
            $causeId = $request->input('cause_id');
            $entityregistrationId = $request->input('entityregistration_id');

            $query = CauseSettlement::with('cause')->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('utr_no', 'like', '%' . $search . '%');
                    $query->orWhere('remark', 'like', '%' . $search . '%');
                });
            }

            if ($entityregistrationId) {
                $query->whereHas('cause', function ($query) use ($entityregistrationId) {
                    $query->where('entity_registration_id', $entityregistrationId);
                });
            }

            if ($causeId) {
                $query->where('cause_id', $causeId);
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $settlements = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'cause_id' => $causeId,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $settlements,
            ];

            $this->response['data'] = $data;

            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $settlement = CauseSettlement::with('cause')->find($id);
            if (!$settlement) {
                throw new ApiStatusZeroException('CauseSettlement not found');
            }
            $this->response['data'] = $settlement;
            return response()->json($this->response);
        });
    }
}
