<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\BankStatus;
use App\Models\EntityRegistration;
use App\Models\EntityBankAccount;
use App\Models\EntityType;
use App\Models\DocumentStatus;

class ProfileController extends Controller
{
    public function updateStep4(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();
            $request->validate([
                'bank_name' => 'nullable|string|max:255',
                'account_number' => 'nullable|min:8',
                'account_holder_name' => 'nullable|string|max:255',
                'ifsc_code' => 'nullable|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
                'branch_name' => 'nullable|string|max:255',
                'cancelled_cheque_document' => 'nullable',
                'cancelled_cheque_document_number' => 'nullable',
            ]);

            $bankAccount = EntityBankAccount::where('entity_registration_id', $user->id)->first();
            if (!$bankAccount) {
                throw new ApiStatusZeroException('Bank account not found');
            }

            $updateData = [];

            if ($request->has('bank_name')) {
                $updateData['bank_name'] = $request->bank_name;
            }

            if ($request->has('account_number')) {
                $updateData['account_number'] = $request->account_number;
            }

            if ($request->has('account_holder_name')) {
                $updateData['account_holder_name'] = $request->account_holder_name;
            }

            if ($request->has('ifsc_code')) {
                $updateData['ifsc_code'] = $request->ifsc_code;
            }

            if ($request->has('branch_name')) {
                $updateData['branch_name'] = $request->branch_name;
            }

            if ($request->has('cancelled_cheque_document_number')) {
                $updateData['cancelled_cheque_document_number'] = $request->cancelled_cheque_document_number;
            }

            $cancelledChequeDocument = $request->cancelled_cheque_document;
            if ($cancelledChequeDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $cancelledChequeDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid cancelled cheque');
                }
                $updateData['cancelled_cheque_document'] = $cancelledChequeDocument;
            }

            if (!empty($updateData)) {
                $bankAccount->update($updateData);
            }

            $bankAccount->update([
                'bank_verification_status_id' => BankStatus::PENDING,
            ]);

            $this->response['msg'] = 'Bank details updated successfully';
            $this->response['data'] = $bankAccount;
            return response()->json($this->response);
        });
    }

    public function updateStep2(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();
            $request->validate([
                'authorized_signatory_name' => 'nullable|string|max:255',
                'authorized_signatory_pan_number' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
                'authorized_signatory_pan_document' => 'nullable',
            ]);

            $entityRegistration = EntityRegistration::find($user->id);
            if (!$entityRegistration) {
                throw new ApiStatusZeroException('User document verification not found');
            }

            $updateData = [];

            if ($request->has('authorized_signatory_name')) {
                $updateData['authorized_signatory_name'] = $request->authorized_signatory_name;
            }

            if ($request->has('authorized_signatory_pan_number')) {
                $updateData['authorized_signatory_pan_number'] = $request->authorized_signatory_pan_number;
            }

            $authorizedSignatoryPanDocument = $request->authorized_signatory_pan_document;
            if ($authorizedSignatoryPanDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $authorizedSignatoryPanDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid authorized signatory PAN card');
                }
                $updateData['authorized_signatory_pan_document'] = $authorizedSignatoryPanDocument;
            }

            if (!empty($updateData)) {
                $entityRegistration->update($updateData);
            }

            $this->response['data'] = $entityRegistration;
            $this->response['msg'] = 'Basic information updated successfully';
            return response()->json($this->response);
        });
    }

    public function updateStep3(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();
            $entityRegistration = EntityRegistration::find($user->id);
            if (!$entityRegistration) {
                throw new ApiStatusZeroException('User document verification not found');
            }

            $updateData = [];
            $hasDocumentUpdate = false;

            if ($entityRegistration->entity_type_id == EntityType::INDIVIDUAL) {
                $request->validate([
                    'id_proof_document' => 'nullable',
                    'id_proof_document_number' => 'nullable|string|max:255',
                    'age_proof_document' => 'nullable',
                    'age_proof_document_number' => 'nullable|string|max:255',
                    'address_proof_document' => 'nullable',
                    'address_proof_document_number' => 'nullable|string|max:255',
                ]);

                $idProofDocument = $request->id_proof_document;
                if ($idProofDocument) {
                    $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $idProofDocument);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException('Please upload a valid ID proof document');
                    }
                    $updateData['id_proof_document'] = $idProofDocument;
                    $hasDocumentUpdate = true;
                }

                if ($request->has('id_proof_document_number')) {
                    $updateData['id_proof_document_number'] = $request->id_proof_document_number;
                }

                $ageProofDocument = $request->age_proof_document;
                if ($ageProofDocument) {
                    $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $ageProofDocument);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException('Please upload a valid age proof document');
                    }
                    $updateData['age_proof_document'] = $ageProofDocument;
                    $hasDocumentUpdate = true;
                }

                if ($request->has('age_proof_document_number')) {
                    $updateData['age_proof_document_number'] = $request->age_proof_document_number;
                }

                $addressProofDocument = $request->address_proof_document;
                if ($addressProofDocument) {
                    $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $addressProofDocument);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException('Please upload a valid address proof document');
                    }
                    $updateData['address_proof_document'] = $addressProofDocument;
                    $hasDocumentUpdate = true;
                }

                if ($request->has('address_proof_document_number')) {
                    $updateData['address_proof_document_number'] = $request->address_proof_document_number;
                }
            } else {
                $request->validate([
                    'organization_name' => 'nullable|string|max:255',
                    'incorporation_document' => 'nullable',
                    'incorporation_document_number' => 'nullable|string|max:255',
                    'incorporation_date' => 'nullable|date',
                    'organization_pan_number' => 'nullable|string|max:255',
                    'organization_pan_document' => 'nullable',
                    'aoa_moa_deed_document' => 'nullable',
                    'aoa_moa_deed_document_number' => 'nullable|string|max:255',
                ]);

                if ($request->has('organization_name')) {
                    $updateData['organization_name'] = $request->organization_name;
                }

                $organizationPanDocument = $request->organization_pan_document;
                if ($organizationPanDocument) {
                    $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $organizationPanDocument);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException('Please upload a valid organization PAN card');
                    }
                    $updateData['organization_pan_document'] = $organizationPanDocument;
                    $hasDocumentUpdate = true;
                }

                if ($request->has('organization_pan_number')) {
                    $updateData['organization_pan_number'] = $request->organization_pan_number;
                }

                $incorporationDocument = $request->incorporation_document;
                if ($incorporationDocument) {
                    $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $incorporationDocument);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException('Please upload a valid certificate of incorporation');
                    }
                    $updateData['incorporation_document'] = $incorporationDocument;
                    $hasDocumentUpdate = true;
                }

                if ($request->has('incorporation_document_number')) {
                    $updateData['incorporation_document_number'] = $request->incorporation_document_number;
                }

                if ($request->has('incorporation_date')) {
                    $updateData['incorporation_date'] = $request->incorporation_date;
                }

                $aoaMoaDeedDocument = $request->aoa_moa_deed_document;
                if ($aoaMoaDeedDocument) {
                    $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $aoaMoaDeedDocument);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException('Please upload a valid AOA/MOA/Deed');
                    }
                    $updateData['aoa_moa_deed_document'] = $aoaMoaDeedDocument;
                    $hasDocumentUpdate = true;
                }

                if ($request->has('aoa_moa_deed_document_number')) {
                    $updateData['aoa_moa_deed_document_number'] = $request->aoa_moa_deed_document_number;
                }
            }

            // Only set document verification status to PENDING if a document was updated
            if ($hasDocumentUpdate) {
                $updateData['document_verification_status_id'] = DocumentStatus::PENDING;
            }

            if (!empty($updateData)) {
                $entityRegistration->update($updateData);
            }

            $this->response['msg'] = 'Document updated successfully';
            $this->response['data'] = $entityRegistration;
            return response()->json($this->response);
        });
    }
}
