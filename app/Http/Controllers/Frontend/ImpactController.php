<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\Impact;
use Illuminate\Http\Request;
use App\Models\CauseApplication;
use App\Models\MarketingExpense;
use App\Models\CauseApplicationStatus;
use App\Models\DonationUtilization;
use App\Models\CauseSettlement;
use App\Models\Volunteer;
use App\Models\DonationType;
use App\Models\PaymentGateways;
use Illuminate\Support\Facades\Schema;

class ImpactController extends Controller
{
    public function completionDetails(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'after_images' => 'required_unless:after_images_sent,1|array',
                'after_images_sent' => 'nullable|integer',

                'thankyou_video' => 'required_unless:thankyou_video_sent,1|nullable|string',
                'thankyou_video_sent' => 'nullable|integer',

                'feedback_video' => 'required_unless:feedback_video_sent,1|nullable|string',
                'feedback_video_sent' => 'nullable|integer',

                'donation_id' => 'nullable|exists:cause_applications,id',
                'donation_type_id' => 'nullable|integer',
            ],
            [
                'after_images.required_unless' => 'After images are required',
                'thankyou_video.required_unless' => 'Thank you video is required',
                'feedback_video.required_unless' => 'Feedback video is required',
                'after_images_sent.required_unless' => 'After images are not sent',
                'thankyou_video_sent.required_unless' => 'Thank you video is not sent',
                'feedback_video_sent.required_unless' => 'Feedback video is not sent',
            ]);

            $donationId = $request->donation_id;
            $donationTypeId = $request->donation_type_id ?? 1;

            $impact = Impact::firstOrNew([
                'donation_id' => $donationId,
                'donation_type_id' => $donationTypeId,
            ]);

            if ($request->after_images && is_array($request->after_images)) {
                $imageNames = [];

                foreach ($request->after_images as $image) {
                    $moveRes = moveImage('uploads/temp', 'uploads/cause_applications', $image);

                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }

                    $imageNames[] = $image;
                }

                $impact->after_images = $imageNames;
            }

            if ($request->thankyou_video) {
                $moveRes = moveImage('uploads/temp', 'uploads/cause_applications/videos', $request->thankyou_video);

                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }

                $impact->thankyou_video = $request->thankyou_video;
            }

            if ($request->feedback_video) {
                $moveRes = moveImage('uploads/temp', 'uploads/cause_applications/videos', $request->feedback_video);

                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }

                $impact->feedback_video = $request->feedback_video;
            }

            $impact->save();

            $this->response['msg'] = 'Impact saved successfully';
            return response()->json($this->response);
        });
    }

    public function completionDetail(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $impact = Impact::select('id', 'donation_id', 'donation_type_id', 'after_images', 'thankyou_video', 'feedback_video')->where('donation_id', $id)->where('donation_type_id', 1)->first();
            if (!$impact) {
                throw new ApiStatusZeroException('Impact not found');
            }
            $this->response['data'] = [
                'impact' => $impact,
            ];
            return response()->json($this->response);
        });
    }

    public function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $impact = Impact::with(['CauseApplication.causeApplicationCategories.causeCategory:id,name',
            'CauseApplication.entityRegistration.bankAccount'])->find($id);
            if (!$impact) {
                throw new ApiStatusZeroException('Impact not found');
            }

            $raisedAmount = $impact->amount;
            $causeApplication = $impact->CauseApplication;
            $commissionPercentage = $causeApplication ? ($causeApplication->commission_percentage ?? 0) : 0;
            $marketingCharges = $raisedAmount * ($commissionPercentage / 100);
            $paymentGatewayCharges = (float) ($causeApplication ? ($causeApplication->payment_gateway_charges ?? 0) : 0);
            
            // Get payment gateway name
            $paymentGatewayName = null;
            if ($causeApplication && $causeApplication->default_payment_gateway_id) {
                $paymentGateway = PaymentGateways::find($causeApplication->default_payment_gateway_id);
                $paymentGatewayName = $paymentGateway ? $paymentGateway->payment_gateway_name : null;
            }

            // Transform cause application data (belongsTo returns single model, not collection)
            if ($causeApplication) {
                if ($causeApplication->causeApplicationCategories && $causeApplication->causeApplicationCategories->isNotEmpty()) {
                    $causeApplication->category_names = $causeApplication->causeApplicationCategories->pluck('causeCategory.name')->filter()->values()->toArray();
                    $causeApplication->makeHidden('causeApplicationCategories');
                } else {
                    $causeApplication->category_names = [];
                }

                // Mask PAN numbers and IFSC code from entityRegistration
                if ($causeApplication->entityRegistration) {
                    $entityRegistration = $causeApplication->entityRegistration;

                    // Mask authorized_signatory_pan_number - show only last 3 characters, mask all others with *
                    if ($entityRegistration->authorized_signatory_pan_number) {
                        $pan = $entityRegistration->authorized_signatory_pan_number;
                        if (strlen($pan) >= 3) {
                            $maskLength = strlen($pan) - 3;
                            $entityRegistration->authorized_signatory_pan_number = str_repeat('*', $maskLength) . substr($pan, -3);
                        }
                    }

                    // Mask organization_pan_number - show only last 3 characters, mask all others with *
                    if ($entityRegistration->organization_pan_number) {
                        $pan = $entityRegistration->organization_pan_number;
                        if (strlen($pan) >= 3) {
                            $maskLength = strlen($pan) - 3;
                            $entityRegistration->organization_pan_number = str_repeat('*', $maskLength) . substr($pan, -3);
                        }
                    }

                    // Mask IFSC code and account number from bankAccount - show only last 3 characters/digits, mask all others with *
                    if ($entityRegistration->bankAccount) {
                        if ($entityRegistration->bankAccount->ifsc_code) {
                            $ifsc = $entityRegistration->bankAccount->ifsc_code;
                            if (strlen($ifsc) >= 3) {
                                $maskLength = strlen($ifsc) - 3;
                                $entityRegistration->bankAccount->ifsc_code = str_repeat('*', $maskLength) . substr($ifsc, -3);
                            }
                        }

                        if ($entityRegistration->bankAccount->account_number) {
                            $accountNumber = $entityRegistration->bankAccount->account_number;
                            if (strlen($accountNumber) >= 3) {
                                $maskLength = strlen($accountNumber) - 3;
                                $entityRegistration->bankAccount->account_number = str_repeat('*', $maskLength) . substr($accountNumber, -3);
                            }
                        }
                    }
                }
            }

            $utilizations = collect();
            $marketingExpenses = collect();
            $settlements = collect();
            $totalMarketingExpenses = 0;
            $totalSettlementAmount = 0;
            $totalUtilizationAmount = 0;

            if ($impact->donation_id) {
                $utilizations = DonationUtilization::with('paymentType')->where('donation_id', $impact->donation_id)->get();
                $marketingExpenses = MarketingExpense::with('paymentType')->where('donation_id', $impact->donation_id)->get();
                $totalMarketingExpenses = $marketingExpenses->sum('amount');
                $totalUtilizationAmount = $utilizations->sum('amount');

                if (Schema::hasTable('cause_settlements')) {
                    $settlements = CauseSettlement::with('paymentType')->where('cause_id', $impact->donation_id)->get();
                    $totalSettlementAmount = $settlements->sum('amount');
                }
            }

            $this->response['data'] = [
                'impact' => $impact,
                'settlements' => $settlements,
                'total_settlement_amount' => $totalSettlementAmount,
                'total_marketing_expenses' => $totalMarketingExpenses,
                'raised_amount' => $raisedAmount,
                'utilizations' => $utilizations,
                'marketing_expenses' => $marketingExpenses,
                'payment_gateway_charges' => $paymentGatewayCharges,
                'payment_gateway_name' => $paymentGatewayName,
                'total_utilization_amount' => $totalUtilizationAmount + $totalMarketingExpenses + $paymentGatewayCharges,
                'balance_amount' => $raisedAmount - $totalUtilizationAmount - $totalMarketingExpenses - $paymentGatewayCharges,
            ];
            return response()->json($this->response);
        });
    }

    public function impactCount(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $causeSupported = Impact::where('donation_type_id', 1)->where('is_published', 1)->count();
            $activeCause = CauseApplication::where('cause_application_status_id', CauseApplicationStatus::APPROVED)->where('is_closed', 0)->count();
            $projectSupported = Impact::where('donation_type_id', 3)->where('is_published', 1)->count();
            $volunteerCount = Volunteer::where('status', 1)->count();
            $this->response['data'] = [
                'cause_supported' => $causeSupported,
                'active_cause' => $activeCause,
                'project_supported' => $projectSupported,
                'volunteer_count' => $volunteerCount,
            ];
            return response()->json($this->response);
        });
    }

    public function impactList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $impacts = Impact::where('is_published', 1)->orderBy('created_at', 'desc');
            $total = $impacts->count();
            $totalPages = ceil($total / $perPage);
            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'list' => $impacts->offset($offset)->limit($perPage)->get(),
            ];
            $this->response['data']['impact'] = $data;
            return response()->json($this->response);
        });
    }

    public function impactShow(Request $request)
    {
        return handleApiRequest(function () use ($request) {

            $id = $request->id;
            $impact = Impact::find($id);
            if (!$impact) {
                throw new ApiStatusZeroException('Impact not found');
            }
            $this->response['data'] = $impact;
            return response()->json($this->response);
        });
    }

    public function publicDetail(Request $request, $id)
    {
        return handleApiRequest(function () use ($id) {
            $impact = Impact::where('is_published', 1)->find($id);
            if (!$impact) {
                throw new ApiStatusZeroException('Impact not found');
            }

            $this->response['data'] = [
                'impact' => $impact,
            ];
            return response()->json($this->response);
        });
    }
}
