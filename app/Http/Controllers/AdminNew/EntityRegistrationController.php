<?php

namespace App\Http\Controllers\AdminNew;

use App\Enums\CauseVerificationStatus;
use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\EntityRegistration;
use App\Models\EntityRegistrationStatus;
use App\Models\BankStatus;
use App\Models\EntityBankAccount;
use App\Models\CauseApplication;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationConfirmedMail;
use App\Models\DocumentStatus;
use App\Models\User;

class EntityRegistrationController extends Controller
{
    /**
     * Get all entity registrations with filters
     */
    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 10;
            $offset = ($page - 1) * $perPage;
            $search = $request->search ?? '';
            $entityRegistrationStatusId = $request->entity_registration_status_id ?? '';
            $entityTypeId = $request->entity_type_id ?? '';
            $organizationTypeId = $request->organization_type_id ?? '';
            $emergencyCategoryId = $request->emergency_category_id ?? '';

            $query = EntityRegistration::with(['entityType', 'organizationType', 'entityEmergencyCategory', 'bankAccount', 'entityRegistrationStatus', 'entityCauseCategories.causeCategory', 'approver'])->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                    $query->orWhere('authorized_signatory_name', 'like', "%{$search}%");
                    $query->orWhere('organization_name', 'like', "%{$search}%");
                    $query->orWhere('email', 'like', "%{$search}%");
                    $query->orWhere('mobile', 'like', "%{$search}%");
                });
            }

            if ($entityRegistrationStatusId) {
                $query->where('entity_registration_status_id', $entityRegistrationStatusId);
            }

            if ($entityTypeId) {
                if ($entityTypeId == 1) {
                    $query->where('entity_type_id', $entityTypeId);
                } else {
                    $query->whereIn('entity_type_id', [2, 3]);
                }
            }

            if ($organizationTypeId) {
                $query->where('organization_type_id', $organizationTypeId);
            }

            if ($emergencyCategoryId) {
                $query->where('emergency_category_id', $emergencyCategoryId);
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'entity_registration_status_id' => $entityRegistrationStatusId,
                'entity_type_id' => $entityTypeId,
                'organization_type_id' => $organizationTypeId,
                'emergency_category_id' => $emergencyCategoryId,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    /**
     * View registration details
     */
    public function show($id)
    {
        return handleApiRequest(function () use ($id) {
            $registration = EntityRegistration::with(['entityType', 'causeApplications.settlements', 'organizationType', 'entityEmergencyCategory', 'bankAccount', 'entityRegistrationStatus', 'entityCauseCategories.causeCategory', 'idProofType', 'ageProofType', 'addressProofType', 'approver'])->find($id);

            if (!$registration) {
                throw new ApiStatusZeroException('Registration not found');
            }

            $this->response['data'] = $registration;
            return response()->json($this->response);
        });
    }

    /**
     * Approve entity registration
     */
    public function updateStatus(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'entity_registration_status_id' => 'required|exists:entity_registration_statuses,id',
                'comment' => 'nullable|string|max:1000',
            ]);

            $id = $request->id;
            $entityRegistrationStatusId = $request->entity_registration_status_id;
            $comment = $request->comment ?? '';

            $registration = EntityRegistration::find($id);
            $bankAccount = EntityBankAccount::where('entity_registration_id', $id)->first();
            if (!$registration) {
                throw new ApiStatusZeroException('Registration not found');
            }

            if ($entityRegistrationStatusId == EntityRegistrationStatus::APPROVED) {
                $registration->update([
                    'verification_status' => 'approved',
                    'entity_registration_status_id' => EntityRegistrationStatus::APPROVED,
                    'approved_by' => $request->user()->id,
                    'approved_at' => now(),
                    'comment' => $comment,
                ]);

                $bankAccount->update([
                    'verification_status' => 'approved',
                    'bank_verification_status_id' => BankStatus::APPROVED,
                    'bank_approved_by' => $request->user()->id,
                    'bank_approved_at' => now(),
                    'comment' => $comment,
                ]);

                $registration->update([
                    'document_verification_status_id' => DocumentStatus::APPROVED,
                    'document_approved_by' => $request->user()->id,
                    'document_approved_at' => now(),
                ]);

                // Send registration confirmed email to user
                Mail::send(new RegistrationConfirmedMail($registration, $registration->email, $registration->name ?? ($registration->organization_name ?? 'User'), false));

                // Send notification email to admins
                $admins = User::where('status', 1)->get();
                foreach ($admins as $admin) {
                    Mail::send(new RegistrationConfirmedMail($registration, $admin->email, $admin->name, true));
                }
            } elseif ($entityRegistrationStatusId == EntityRegistrationStatus::REJECTED) {
                $registration->update([
                    'verification_status' => 'rejected',
                    'entity_registration_status_id' => EntityRegistrationStatus::REJECTED,
                    'rejected_by' => $request->user()->id,
                    'rejected_at' => now(),
                    'rejection_reason' => $comment,
                    'comment' => $comment,
                ]);

                $bankAccount->update([
                    'verification_status' => 'rejected',
                    'bank_verification_status_id' => BankStatus::REJECTED,
                    'comment' => $comment,
                ]);

                $registration->update([
                    'document_verification_status_id' => DocumentStatus::REJECTED,
                    'comment' => $comment,
                ]);

                // todo: send email to the user with the rejection status
            } else {
                $registration->update([
                    'entity_registration_status_id' => $entityRegistrationStatusId,
                    'comment' => $comment,
                ]);

                $bankAccount->update([
                    'verification_status' => 'rejected',
                    'bank_verification_status_id' => $entityRegistrationStatusId,
                    'comment' => $comment,
                ]);

                $registration->update([
                    'document_verification_status_id' => $entityRegistrationStatusId,
                    'comment' => $comment,
                ]);

            }

            $this->response['msg'] = 'Registration status updated';
            return response()->json($this->response);
        });
    }

    public function updateBankStatus(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'bank_verification_status_id' => 'required|exists:bank_statuses,id',
                'comment' => 'nullable|string|max:1000',
            ]);

            $id = $request->id;
            $bankVerificationStatusId = $request->bank_verification_status_id;
            $comment = $request->comment ?? '';

            $bankAccount = EntityBankAccount::find($id);
            if (!$bankAccount) {
                throw new ApiStatusZeroException('Bank account not found');
            }

            if ($bankVerificationStatusId == BankStatus::APPROVED) {
                $bankAccount->update([
                    'verification_status' => 'approved',
                    'bank_verification_status_id' => BankStatus::APPROVED,
                    'bank_approved_by' => $request->user()->id,
                    'bank_approved_at' => now(),
                    'comment' => $comment,
                ]);
            } elseif ($bankVerificationStatusId == BankStatus::REJECTED) {
                $bankAccount->update([
                    'verification_status' => 'rejected',
                    'bank_verification_status_id' => BankStatus::REJECTED,
                    'comment' => $comment,
                ]);

                // todo: send email to the user with the rejection status
            } else {
                $bankAccount->update([
                    'bank_verification_status_id' => $bankVerificationStatusId,
                    'comment' => $comment,
                ]);
            }

            $this->response['msg'] = 'Bank verification status updated';
            return response()->json($this->response);
        });
    }

    public function updateDocumentStatus(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'document_verification_status_id' => 'required|exists:document_statuses,id',
                'comment' => 'nullable|string|max:1000',
            ]);

            $id = $request->id;
            $documentVerificationStatusId = $request->document_verification_status_id;
            $comment = $request->comment ?? '';

            $registration = EntityRegistration::find($id);
            if (!$registration) {
                throw new ApiStatusZeroException('Registration not found');
            }

            if ($documentVerificationStatusId == DocumentStatus::APPROVED) {
                $registration->update([

                    'verification_status' => 'approved',
                    'document_verification_status_id' => DocumentStatus::APPROVED,
                    'document_approved_by' => $request->user()->id,
                    'document_approved_at' => now(),
                    'comment' => $comment,
                ]);
            } elseif ($documentVerificationStatusId == DocumentStatus::REJECTED) {
                $registration->update([
                    'verification_status' => 'rejected',
                    'document_verification_status_id' => DocumentStatus::REJECTED,
                    'comment' => $comment,
                ]);

                // todo: send email to the user with the rejection status
            } else {
                $registration->update([
                    'document_verification_status_id' => $documentVerificationStatusId,
                    'comment' => $comment,
                ]);
            }

            $this->response['msg'] = 'Document verification status updated';
            return response()->json($this->response);
        });
    }

    public function overview(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $entityRegistration = EntityRegistration::select('id', 'name', 'email', 'mobile', 'entity_type_id', 'organization_type_id', 'emergency_category_id', 'created_at')
                ->with(['causeApplications'])
                ->find($request->id);

            if (!$entityRegistration) {
                throw new ApiStatusZeroException('Entity registration not found');
            }
            $totalAmount = $entityRegistration->causeApplications->sum('amount');
            $totalRaisedAmount = $entityRegistration->causeApplications->sum('raised_amount');
            $totalSettledAmount = $entityRegistration->causeApplications->sum('settled_amount');
            $totalRemainingAmount = $entityRegistration->causeApplications->sum('remaining_amount');

            // Add totals to the response
            $entityRegistration->total_amount = $totalAmount;
            $entityRegistration->total_raised_amount = $totalRaisedAmount;
            $entityRegistration->total_settled_amount = $totalSettledAmount;
            $entityRegistration->total_remaining_amount = $totalRemainingAmount;

            $this->response['data'] = $entityRegistration;
            return response()->json($this->response);
        });
    }

    function updateDetail(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'id' => 'required|exists:entity_registrations,id',
                'name' => 'nullable|string|max:255',
                'mobile' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'bank_name' => 'nullable|string|max:255',
                'account_number' => 'nullable|string|max:50',
                'account_holder_name' => 'nullable|string|max:255',
                'ifsc_code' => 'nullable|string|max:11',
                'branch_name' => 'nullable|string|max:255',
                'cancelled_cheque_document' => 'nullable|string',
                'cancelled_cheque_document_number' => 'nullable|string|max:255',
            ]);

            $entityRegistration = EntityRegistration::find($request->id);

            if (!$entityRegistration) {
                throw new ApiStatusZeroException('Entity registration not found');
            }

            // Update entity registration fields
            if ($request->has('name')) {
                if($entityRegistration->entity_type_id == 1) {
                    $entityRegistration->name = $request->name;
                } else {
                    $entityRegistration->authorized_signatory_name = $request->name;
                }
            }

            if ($request->has('mobile')) {
                $entityRegistration->mobile = $request->mobile;
            }
            if ($request->has('email')) {
                $entityRegistration->email = $request->email;
            }
            $entityRegistration->save();

            // Update or create bank account
            $bankAccount = EntityBankAccount::where('entity_registration_id', $request->id)->first();

            if ($bankAccount) {
                // Update existing bank accoun
                if ($request->has('bank_name')) {
                    $bankAccount->bank_name = $request->bank_name;
                }
                if ($request->has('account_number')) {
                    $bankAccount->account_number = $request->account_number;
                }
                if ($request->has('account_holder_name')) {
                    $bankAccount->account_holder_name = $request->account_holder_name;
                }
                if ($request->has('ifsc_code')) {
                    $bankAccount->ifsc_code = $request->ifsc_code;
                }
                if ($request->has('branch_name')) {
                    $bankAccount->branch_name = $request->branch_name;
                }
                if ($request->has('cancelled_cheque_document_number')) {
                    $bankAccount->cancelled_cheque_document_number = $request->cancelled_cheque_document_number;
                }

                $cancelledChequeDocument = $request->cancelled_cheque_document;
                if ($cancelledChequeDocument) {
                    $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $cancelledChequeDocument);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException('Please upload a valid cancelled cheque');
                    }
                    $bankAccount->cancelled_cheque_document = $cancelledChequeDocument;
                }

                $bankAccount->save();
            }

            $this->response['msg'] = 'Entity registration updated successfully';
            return response()->json($this->response);
        });
    }
}
