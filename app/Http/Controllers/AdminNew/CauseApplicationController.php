<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\CauseApplication;
use App\Models\CauseApplicationCategory;
use App\Models\CauseApplicationQuotation;
use App\Models\CauseApplicationStatus;
use App\Models\Donation;
use App\Models\Impact;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\CauseStatusMail;
use App\Models\DonationType;

class CauseApplicationController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $offset = ($page - 1) * $perPage;
            $search = $request->input('search', '');
            $status = $request->input('status', '');

            $query = CauseApplication::with(['causeApplicationCategories.causeCategory', 'causeApplicationStatus'])->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($status !== '') {
                if (in_array($status, ['0', '1'], true)) {
                    $query->where('status', $status);
                } else {
                    $query->whereHas('causeApplicationStatus', function ($q) use ($status) {
                        $q->where('code', $status);
                    });
                }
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
            $causeApplication = CauseApplication::with(['causeApplicationCategories.causeCategory'])->find($id);
            if (!$causeApplication) {
                throw new ApiStatusZeroException('Cause application not found');
            }
            $this->response['data'] = $causeApplication;
            return response()->json($this->response);
        });
    }

    // function updateStatus(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $user = $request->user();
    //         $userId = $user->id;

    //         $validationRules = [
    //             'id' => 'required|exists:cause_applications,id',
    //             'cause_application_status_id' => 'required|exists:cause_application_statuses,id',
    //             'comment' => 'nullable|string|max:1000',
    //         ];

    //         // Add validation for payment charges when approving
    //         if ($request->input('cause_application_status_id') == CauseApplicationStatus::APPROVED) {
    //             // $validationRules['payment_gateway_charges'] = 'nullable|numeric|min:0|max:1000';
    //             // $validationRules['panel_charges'] = 'nullable|numeric|min:0|max:1000';
    //             $validationRules['commission_percentage'] = 'nullable|numeric|min:0|max:100';
    //         }

    //         $request->validate($validationRules);

    //         $id = $request->input('id');
    //         $causeApplicationStatusId = $request->input('cause_application_status_id');
    //         $comment = $request->input('comment');

    //         $causeApplication = CauseApplication::find($id);
    //         if (!$causeApplication) {
    //             throw new ApiStatusZeroException('Cause application not found');
    //         }

    //         if ($causeApplicationStatusId == CauseApplicationStatus::APPROVED) {
    //             $paymentGatewayCharges = $request->input('payment_gateway_charges');
    //             $panelCharges = $request->input('panel_charges');
    //             $commissionPercentage = $request->input('commission_percentage') ?? 0;

    //             $commissionAmount = $causeApplication->amount * ($commissionPercentage / 100);
    //             $totalAmount = $causeApplication->amount + $commissionAmount;

    //             $updateData = [
    //                 'status' => 'approved',
    //                 'cause_application_status_id' => $causeApplicationStatusId,
    //                 'approved_by' => $userId,
    //                 'approved_at' => now(),
    //                 'comment' => $comment,
    //                 'total_amount' => $totalAmount,
    //                 'commission_percentage' => $commissionPercentage,
    //             ];

    //             // Add payment charges if provided
    //             $updateData['payment_gateway_charges'] = $paymentGatewayCharges ?? 0;
    //             $updateData['panel_charges'] = $panelCharges ?? 0;

    //             $donationType = DonationType::where('id', 1)->first();
    //             $updateData['default_payment_gateway_id'] = $donationType->default_payment_gateway_id;

    //             $causeApplication->update($updateData);

    //             try {
    //                 $client = new \GuzzleHttp\Client();
    //                 $response = $client->post('https://api.razorpay.com/v1/payments/qr_codes', [
    //                     'auth' => [env('RAZORPAY_KEY'), env('RAZORPAY_SECRET')],
    //                     'json' => [
    //                         'type' => 'upi_qr',
    //                         'name' => $causeApplication->name,
    //                         'usage' => 'multiple_use',
    //                         'fixed_amount' => false,
    //                         'notes' => [
    //                             'event_id' => $causeApplication->id,
    //                             'event_name' => $causeApplication->name,
    //                         ],
    //                     ],
    //                 ]);

    //                 $data = json_decode($response->getBody(), true);
    //                 $qrCode = extractQrCodeFromImage($data['image_url']);
    //                 $causeApplication->razorpay_qr_id = $data['id'];
    //                 $causeApplication->qr_image_url = $qrCode;
    //                 $causeApplication->qr_response = json_encode($data);
    //                 $causeApplication->save();
    //             } catch (\Exception $e) {
    //                 Log::error('Error generating QR code: ' . $e->getMessage());
    //             }

    //             // Send status email to cause creator
    //             if ($causeApplication->cause_application_status_id != CauseApplicationStatus::APPROVED) {
    //                 $causeApplication->load('entityRegistration');
    //                 if ($causeApplication->entityRegistration) {
    //                     Mail::send(new CauseStatusMail($causeApplication, $causeApplication->entityRegistration->email, $causeApplication->entityRegistration->name ?? $causeApplication->entityRegistration->organization_name, 'approved', $comment));
    //                 }
    //             }
    //         } elseif ($causeApplicationStatusId == CauseApplicationStatus::REJECTED) {
    //             $causeApplication->update([
    //                 'status' => 'rejected',
    //                 'cause_application_status_id' => $causeApplicationStatusId,
    //                 'rejected_by' => $userId,
    //                 'rejected_at' => now(),
    //                 'comment' => $comment,
    //             ]);

    //             // Send status email to cause creator
    //             $causeApplication->load('entityRegistration');
    //             if ($causeApplication->entityRegistration) {
    //                 Mail::send(new CauseStatusMail($causeApplication, $causeApplication->entityRegistration->email, $causeApplication->entityRegistration->name ?? $causeApplication->entityRegistration->organization_name, 'rejected', $comment));
    //             }
    //         } else {
    //             $causeApplication->update([
    //                 'cause_application_status_id' => $causeApplicationStatusId,
    //                 'comment' => $comment,
    //             ]);

    //             // Send status email for other status updates
    //             $causeApplication->load('entityRegistration');
    //             if ($causeApplication->entityRegistration) {
    //                 Mail::send(new CauseStatusMail($causeApplication, $causeApplication->entityRegistration->email, $causeApplication->entityRegistration->name ?? $causeApplication->entityRegistration->organization_name, $causeApplication->status ?? 'pending', $comment));
    //             }
    //         }

    //         $this->response['msg'] = 'Cause application status updated';
    //         $this->response['data'] = [
    //             'qr_image_url' => $causeApplication->qr_image_url,
    //         ];
    //         return response()->json($this->response);
    //     });
    // }

    // function updateCauseStatus(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $user = $request->user();
    //         $userId = $user->id;

    //         $request->validate([
    //             'id' => 'required|exists:cause_applications,id',
    //             'status' => 'required',
    //         ]);

    //         $id = $request->input('id');
    //         $status = $request->input('status');

    //         $causeApplication = CauseApplication::find($id);
    //         if (!$causeApplication) {
    //             throw new ApiStatusZeroException('Cause application not found');
    //         }
    //         $causeApplication->status = $status;
    //         $causeApplication->save();
    //         $this->response['msg'] = 'Cause application status updated';
    //         return response()->json($this->response);
    //     });
    // }

    // function updateCauseAmount(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $request->validate([
    //             'id' => 'required|exists:cause_applications,id',
    //             'amount' => 'required',
    //         ]);

    //         $id = $request->input('id');
    //         $amount = $request->input('amount');

    //         $causeApplication = CauseApplication::find($id);
    //         if (!$causeApplication) {
    //             throw new ApiStatusZeroException('Cause application not found');
    //         }
    //         $commissionAmount = $amount * ($causeApplication->commission_percentage / 100);
    //         $totalAmount = $amount + $commissionAmount;

    //         // Validate that raised_amount is not greater than total_amount before updating
    //         if($causeApplication->raised_amount > $totalAmount){
    //             throw new ApiStatusZeroException('Raised amount cannot be greater than total amount');
    //         }

    //         $causeApplication->amount = $amount;
    //         $causeApplication->total_amount = $totalAmount;
    //         $causeApplication->save();

    //         if($causeApplication->raised_amount == $totalAmount){
    //             $causeApplication->is_closed = 1;
    //             $causeApplication->is_completed = 1;
    //             $causeApplication->save();
    //         }
    //         $this->response['msg'] = 'Cause application amount updated';
    //         return response()->json($this->response);
    //     });
    // }

    // function updateDetail(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $validation = Validator::make($request->all(), [
    //             'id' => 'required|exists:cause_applications,id',
    //             'name' => 'required|string',
    //             'category_ids' => 'array',
    //         ]);

    //         if ($validation->fails()) {
    //             throw new ApiStatusZeroException(implode(', ', Arr::flatten($validation->errors()->toArray())));
    //         }

    //         $causeApplication = CauseApplication::find($request->id);

    //         if (!$causeApplication) {
    //             throw new ApiStatusZeroException('Cause application not found');
    //         }

    //         $photos = $request->photos;
    //         if ($photos && is_array($photos)) {
    //             $photoNames = [];
    //             foreach ($photos as $photo) {
    //                 $moveRes = resizeAndMoveImage($photo, 'uploads/cause_applications', 'cause');
    //                 if (!$moveRes['success']) {
    //                     throw new ApiStatusZeroException($moveRes['error']);
    //                 }
    //                 $photoNames[] = $photo;
    //             }
    //             $causeApplication->photos = $photoNames;
    //         }

    //         if ($request->video) {
    //             $moveRes = moveImage('uploads/temp', 'uploads/cause_applications/videos', $request->video);
    //             if (!$moveRes['success']) {
    //                 throw new ApiStatusZeroException($moveRes['error']);
    //             }
    //             $causeApplication->video = $request->video;
    //         }

    //         $causeApplication->name = $request->name;
    //         $causeApplication->slug = createSlug('cause_applications', $request->name, $causeApplication->id);
    //         $causeApplication->description = $request->description;
    //         $causeApplication->short_description = $request->short_description;
    //         $causeApplication->show_on_home = $request->show_on_home;
    //         $causeApplication->save();
    //         if($request->amount + $causeApplication->commission_percentage == $causeApplication->raised_amount){
    //             $causeApplication->is_closed = 1;
    //         }
    //         if ($request->has('category_ids')) {
    //             $categoryIds = $request->category_ids ?? [];

    //             if (!empty($categoryIds)) {
    //                 $causeApplication->causeApplicationCategories()->whereNotIn('cause_category_id', $categoryIds)->delete();
    //             } else {
    //                 $causeApplication->causeApplicationCategories()->delete();
    //             }
    //             foreach ($categoryIds as $categoryId) {
    //                 $category = CauseApplicationCategory::withTrashed()->firstOrNew([
    //                     'cause_application_id' => $causeApplication->id,
    //                     'cause_category_id' => $categoryId,
    //                 ]);

    //                 $category->deleted_at = null;
    //                 $category->save();
    //             }
    //         }


    //         $this->response['msg'] = 'Cause application updated successfully';
    //         return response()->json($this->response);
    //     });
    // }

    function causeApplicationSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $validation = Validator::make($request->all(), [
                'name' => 'required|string',
                'description' => 'required|string',
                'short_description' => 'required|string',
                'show_on_home' => 'nullable',
                'amount' => 'required',
                'special_appeal' => 'nullable',
                'category_ids' => 'array',
                'photos' => 'nullable|array',
                'photos.*' => 'nullable|string',
                'video' => 'nullable|string',
                'primary_image' => 'required|string',
            ]);

            if ($validation->fails()) {
                throw new ApiStatusZeroException(implode(', ', Arr::flatten($validation->errors()->toArray())));
            }
            if($request->id){
                $causeApplication = CauseApplication::find($request->id);
                if (!$causeApplication) {
                    throw new ApiStatusZeroException('Cause application not found');
                }
            } else {
                $causeApplication = new CauseApplication();
            }

            $causeApplication->entity_registration_id  = 1;
            $causeApplication->name = $request->name;
            $causeApplication->slug = createSlug('cause_applications', $request->name, $causeApplication->id);
            $causeApplication->description = $request->description;
            $causeApplication->short_description = $request->short_description;
            $causeApplication->show_on_home = $request->show_on_home;
            $causeApplication->amount = $request->amount;
            $causeApplication->special_appeal = $request->special_appeal;
            if ($request->has('status')) {
                $causeApplication->status = $request->status;
            }

            if ($request->video) {
                $moveRes = moveImage('uploads/temp', 'uploads/cause_applications/videos', $request->video);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $causeApplication->video = $request->video;
            }

            if ($request->primary_image) {
                $moveRes = moveImage('uploads/temp', 'uploads/cause_applications', $request->primary_image);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $causeApplication->primary_image = $request->primary_image;
            }

            $photos = $request->photos;
            if ($photos && is_array($photos)) {
                $photoNames = [];
                foreach ($photos as $photo) {
                    $moveRes = resizeAndMoveImage($photo, 'uploads/cause_applications', 'cause');
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }
                    $photoNames[] = $photo;
                }
                $causeApplication->photos = $photoNames;
            }

            $causeApplication->save();

            if ($request->has('category_ids')) {
                $categoryIds = $request->category_ids ?? [];
                if (! empty($categoryIds)) {
                    $causeApplication->causeApplicationCategories()->whereNotIn('cause_category_id', $categoryIds)->delete();
                } else {
                    $causeApplication->causeApplicationCategories()->delete();
                }

                foreach ($categoryIds as $categoryId) {
                    $category = CauseApplicationCategory::withTrashed()->firstOrNew([
                        'cause_application_id' => $causeApplication->id,
                        'cause_category_id' => $categoryId,
                    ]);
                    $category->deleted_at = null;
                    $category->save();
                }
            }

            $this->response['msg'] = 'Cause application saved successfully';
            return response()->json($this->response);
        });
    }

    function offlineDonation(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'donor_name' => 'required',
                'donor_email' => 'required',
            ]);

            $donationNumber = generateDonationNumber($request->post('cause_application_id'));
            $offlineDonation = new Donation();
            $offlineDonation->donation_number = $donationNumber;
            $offlineDonation->donor_name = $request->post('donor_name');
            $offlineDonation->cause_application_id = $request->post('cause_application_id');
            $offlineDonation->donor_email = $request->post('donor_email');
            $offlineDonation->donor_contact = $request->post('donor_contact');
            $offlineDonation->donation_amount = $request->post('donation_amount');
            $offlineDonation->total_amount = $request->post('donation_amount');
            $offlineDonation->comment = $request->post('comment');
            $offlineDonation->save();

            $causeApplication = CauseApplication::find($offlineDonation->cause_application_id);
            if ($causeApplication) {
                $causeApplication->increment('raised_amount', $offlineDonation->donation_amount);
                Log::info('Cause application raised amount updated', [
                    'cause_application_id' => $causeApplication->id,
                    'donation_amount' => $offlineDonation->donation_amount,
                    'new_raised_amount' => $causeApplication->raised_amount,
                ]);
            }

            $this->response['msg'] = 'Record saved';
            return response()->json($this->response);
        });
    }

    function causeApplicationOverview(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $causeApplication = CauseApplication::select('id', 'name', 'amount','payment_gateway_charges', 'total_amount', 'commission_percentage', 'raised_amount', 'is_utilized', 'published_to_impact', 'is_closed', 'is_completed', 'settled_amount', 'remaining_amount', 'created_at')->find($id);
            $causeApplication->commission_amount = ($causeApplication->amount * ($causeApplication->commission_percentage / 100)) - $causeApplication->payment_gateway_charges;
            $causeApplication->settlement_amount = floatval(($causeApplication->raised_amount/(1+($causeApplication->commission_percentage/100))));
            $causeApplication->payment_gateway_charges = $causeApplication->payment_gateway_charges ?? 0;
            
            if (!$causeApplication) {
                throw new ApiStatusZeroException('Cause application not found');
            }
            $recentDonations = $causeApplication->donations()->orderBy('created_at', 'desc')->limit(5)->get();

            $this->response['data'] = [
                'cause_application' => $causeApplication,
                'recent_donations' => $recentDonations,
            ];
            return response()->json($this->response);
        });
    }


    function updateQuotationStatus(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();
            $userId = $user->id;

            $validationRules = [
                'quotation_id' => 'required|exists:cause_application_quotations,id',
                'comment' => 'nullable|string|max:1000',
                'status' => 'required',
            ];

            $request->validate($validationRules);
            $quotationId = $request->input('quotation_id');
            $comment = $request->input('comment');
            $status = $request->input('status');
            $quotation = CauseApplicationQuotation::find($quotationId);
            if (!$quotation) {
                throw new ApiStatusZeroException('Quotation not found');
            }

            $quotation->status = $request->input('status');
            $quotation->verified_by = $userId;
            $quotation->comment = $comment;
            $quotation->save();
            $this->response['msg'] = 'Quotation status updated';
            return response()->json($this->response);
        });
    }

    public function updatePublishStatus(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->id;

            $cause = CauseApplication::find($id);
            if (!$cause) {
                throw new ApiStatusZeroException('Cause application not found');
            }
            $cause->published_to_impact = $cause->published_to_impact ? 0 : 1;
            $cause->save();

            $impact = Impact::where('donation_id', $cause->id)->where('donation_type_id', 1)->first();

            if ($impact) {
                $impact->is_published = $impact->is_published ? 0 : 1;
                $impact->save();
            }

            $this->response['msg'] = 'Cause application publish status updated';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $causeApplication = CauseApplication::find($id);
            if (!$causeApplication) {
                throw new ApiStatusZeroException('Cause application not found');
            }
            $causeApplication->delete();
            $causeApplication->causeApplicationCategories()->delete();
            $this->response['msg'] = 'Cause application deleted successfully';
            return response()->json($this->response);
        });
    }
}
