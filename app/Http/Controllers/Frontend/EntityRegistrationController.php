<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\EntityRegistration;
use App\Models\EntityDocument;
use App\Models\EntityBankAccount;
use App\Models\EntityRegistrationSession;
use App\Models\OtpVerification;
use App\Models\Categories;
use App\Models\EntityCauseCategory;
use App\Models\EntityRegistrationStatus;
use App\Models\OrganizationType;
use App\Models\TempEntityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Mail\RegistrationOTPMail;
use App\Mail\RegistrationUnderReviewMail;
use App\Services\SmsService;
use Illuminate\Validation\ValidationException;

class EntityRegistrationController extends Controller
{
    // Send Email OTP
    public function sendEmailOtp(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
            ]);

            $otp = rand(100000, 999999);
            $expiresAt = now()->addMinutes(15);

            $otpVerification = new OtpVerification();
            $otpVerification->email = $request->email;
            $otpVerification->otp = $otp;
            $otpVerification->expires_at = $expiresAt;
            $otpVerification->verified = false;
            $otpVerification->save();

            // Send OTP via email using queue
            Mail::to($request->email)->send(new RegistrationOTPMail($request->email, $otp));

            $this->response['msg'] = 'OTP sent to email successfully';
            return response()->json($this->response);
        });
    }

    // Verify Email OTP
    public function verifyEmailOtp(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|digits:6',
            ]);

            $otpRecord = OtpVerification::where('email', $request->email)->latest()->first();

            if ($request->otp != config('constants.DEFAULT_OTP')) {
                if (!$otpRecord || now()->greaterThan($otpRecord->expires_at) || $request->otp != $otpRecord->otp) {
                    throw new ApiStatusZeroException('Invalid or expired OTP');
                }
            }

            $otpRecord->verified = true;
            $otpRecord->save();

            $this->response['msg'] = 'Email verified successfully';
            return response()->json($this->response);
        });
    }

    // Send Mobile OTP
    public function sendMobileOtp(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'mobile' => 'required|digits:10',
            ]);

            $otp = rand(100000, 999999);
            $expiresAt = now()->addMinutes(15);

            $otpVerification = new OtpVerification();
            $otpVerification->mobile = $request->mobile;
            $otpVerification->otp = $otp;
            $otpVerification->expires_at = $expiresAt;
            $otpVerification->verified = false;
            $otpVerification->save();

            // In production, send SMS here. For now, we'll send email notification
            $smsService = new SmsService();
            $smsService->sendTemplateSms('mobile_otp', $request->mobile, ['otp' => $otp]);

            $this->response['msg'] = 'OTP sent to mobile successfully';
            return response()->json($this->response);
        });
    }

    // Verify Mobile OTP
    public function verifyMobileOtp(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'mobile' => 'required|digits:10',
                'otp' => 'required|digits:6',
            ]);

            $otpRecord = OtpVerification::where('mobile', $request->mobile)->latest()->first();

            if ($request->otp != config('constants.DEFAULT_OTP')) {
                if (!$otpRecord || now()->greaterThan($otpRecord->expires_at) || $request->otp != $otpRecord->otp) {
                    throw new ApiStatusZeroException('Invalid or expired OTP');
                }
            }

            $otpRecord->verified = true;
            $otpRecord->save();

            $this->response['msg'] = 'Mobile verified successfully';
            return response()->json($this->response);
        });
    }

    // Step 1: Entity Type Selection
    public function step1(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'entity_type_id' => 'required|exists:entity_types,id',
                'organization_type_id' => 'required|exists:organization_types,id',
            ]);

            $sessionToken = $request->session_token;
            if (!$sessionToken) {
                while (true) {
                    $sessionToken = Str::random(64);
                    $existing = TempEntityRegistration::where('session_token', $sessionToken)->first();
                    if (!$existing) {
                        break;
                    }
                }
            }

            // if ($request->session_token) {
            //     $session = TempEntityRegistration::where('session_token', $request->session_token)->first();
            //     if (!$session) {
            //         throw new ApiStatusZeroException("Invalid or expired session! Please start from the beginning.");
            //     }
            //     $sessionToken = $session->session_token;
            // } else {
            //     while (true) {
            //         $existing = TempEntityRegistration::where('session_token', $sessionToken)->first();
            //         if (!$existing) {
            //             break;
            //         }
            //         $sessionToken = Str::random(64);
            //     }
            // }

            $registration = TempEntityRegistration::updateOrCreate(
                [
                    'session_token' => $sessionToken,
                ],
                [
                    'session_token' => $sessionToken,
                    'entity_type_id' => $request->entity_type_id,
                    'organization_type_id' => $request->organization_type_id,
                    'current_step' => 1,
                ],
            );

            $this->response['data'] = [
                'session_token' => $sessionToken,
                'registration_id' => $registration->id,
                'current_step' => $registration->current_step,
            ];
            return response()->json($this->response);
        });
    }

    // Step 2: Basic Information & OTP Verification for individuals
    public function step2Individual(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'mobile' => 'required|digits:10|unique:entity_registrations,mobile,' . $request->registration_id,
                'email' => 'required|email|unique:entity_registrations,email,' . $request->registration_id,
            ]);

            $session = TempEntityRegistration::where('session_token', $request->session_token)->first();
            if (!$session) {
                throw new ApiStatusZeroException('Invalid or expired session! Please start from the beginning.');
            }

            $mobileVerified = OtpVerification::where('mobile', $request->mobile)->latest()->first();
            $emailVerified = OtpVerification::where('email', $request->email)->latest()->first();

            if (!$mobileVerified || !$mobileVerified->verified || now()->subMinutes(30)->greaterThan($mobileVerified->created_at)) {
                throw new ApiStatusZeroException('Please verify your mobile first');
            }

            if (!$emailVerified || !$emailVerified->verified || now()->subMinutes(30)->greaterThan($emailVerified->created_at)) {
                throw new ApiStatusZeroException('Please verify your email first');
            }

            $mobileVerified->delete();
            $emailVerified->delete();

            $session->update([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'email_verified' => true,
                'mobile_verified' => true,
                'current_step' => 2,
            ]);

            $this->response['data'] = $session;
            $this->response['msg'] = 'Basic information saved successfully';
            return response()->json($this->response);
        });
    }

    // Step 2: Basic Information & OTP Verification for non-individuals
    public function step2NonIndividual(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'authorized_signatory_name' => 'required|string|max:255',
                'authorized_signatory_pan_number' => 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
                'authorized_signatory_pan_document' => 'required',
                'mobile' => 'required|digits:10',
                'email' => 'required|email',
            ]);

            $mobileExists = EntityRegistration::where('mobile', $request->mobile)->first();
            if ($mobileExists) {
                throw ValidationException::withMessages([
                    'mobile' => 'Mobile number already exists',
                ]);
            }

            $emailExists = EntityRegistration::where('email', $request->email)->first();
            if ($emailExists) {
                throw ValidationException::withMessages([
                    'email' => 'Email already exists',
                ]);
            }

            $session = TempEntityRegistration::where('session_token', $request->session_token)->first();
            if (!$session) {
                throw new ApiStatusZeroException('Invalid or expired session! Please start from the beginning.');
            }

            $emailVerified = OtpVerification::where('email', $request->email)->latest()->first();
            $mobileVerified = OtpVerification::where('mobile', $request->mobile)->latest()->first();

            if (!$mobileVerified || !$mobileVerified->verified || now()->subMinutes(30)->greaterThan($mobileVerified->created_at)) {
                throw new ApiStatusZeroException('Please verify your mobile first');
            }

            if (!$emailVerified || !$emailVerified->verified || now()->subMinutes(30)->greaterThan($emailVerified->created_at)) {
                throw new ApiStatusZeroException('Please verify your email first');
            }

            $authorizedSignatoryPanDocument = $request->authorized_signatory_pan_document;
            if ($authorizedSignatoryPanDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $authorizedSignatoryPanDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid authorized signatory PAN card');
                }
            }

            $session->update([
                'authorized_signatory_name' => $request->authorized_signatory_name,
                'authorized_signatory_pan_number' => $request->authorized_signatory_pan_number,
                'authorized_signatory_pan_document' => $authorizedSignatoryPanDocument,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'email_verified' => true,
                'mobile_verified' => true,
                'current_step' => 2,
            ]);

            $this->response['data'] = $session;
            $this->response['msg'] = 'Basic information saved successfully';
            return response()->json($this->response);
        });
    }

    // Step 3: Document Uploads for individuals
    public function step3Individual(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'id_proof_type_id' => 'required|exists:document_types,id',
                'id_proof_document' => 'required',
                'id_proof_document_number' => 'required',

                'age_proof_type_id' => 'required|exists:document_types,id',
                'age_proof_document' => 'required',
                'age_proof_document_number' => 'required',
                'dob' => 'required|date',

                'address_proof_type_id' => 'required|exists:document_types,id',
                'address_proof_document' => 'required',
                'address_proof_document_number' => 'required',
                'address' => 'required',
                'pincode' => 'required|digits:6',
                'area' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
            ]);

            $session = TempEntityRegistration::where('session_token', $request->session_token)->first();
            if (!$session) {
                throw new ApiStatusZeroException('Invalid or expired session! Please start from the beginning.');
            }

            $idProofDocument = $request->id_proof_document;
            $ageProofDocument = $request->age_proof_document;
            $addressProofDocument = $request->address_proof_document;

            if ($idProofDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $idProofDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid ID proof document');
                }
            }
            if ($ageProofDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $ageProofDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid age proof document');
                }
            }
            if ($addressProofDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $addressProofDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid address proof document');
                }
            }

            $session->update([
                'id_proof_type_id' => $request->id_proof_type_id,
                'id_proof_document' => $idProofDocument,
                'id_proof_document_number' => $request->id_proof_document_number,
                'age_proof_type_id' => $request->age_proof_type_id,
                'age_proof_document' => $ageProofDocument,
                'age_proof_document_number' => $request->age_proof_document_number,
                'dob' => $request->dob,
                'address_proof_type_id' => $request->address_proof_type_id,
                'address_proof_document' => $addressProofDocument,
                'address_proof_document_number' => $request->address_proof_document_number,
                'address' => $request->address,
                'pincode' => $request->pincode,
                'area' => $request->area,
                'city' => $request->city,
                'state' => $request->state,
                'current_step' => 3,
            ]);

            $this->response['msg'] = 'Document uploaded successfully';
            $this->response['data'] = $session;
            return response()->json($this->response);
        });
    }

    // Step 3: Document Uploads for non-individuals
    public function step3NonIndividual(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate(
                [
                    'organization_name' => 'required|string|max:255',
                    'incorporation_document' => 'required',
                    'incorporation_document_number' => 'required',
                    'incorporation_date' => 'required|date',
                    'organization_pan_number' => 'required',
                    'organization_pan_document' => 'required',
                    'aoa_moa_deed_document' => 'required',
                    'aoa_moa_deed_document_number' => 'nullable',
                    'address_proof_document' => 'required',
                    'address_proof_document_number' => 'required',
                    'address' => 'required',
                    'pincode' => 'required|digits:6',
                    'area' => 'required|string|max:255',
                    'city' => 'required|string|max:255',
                    'state' => 'required|string|max:255',
                ],
                [
                    'incorporation_document.required' => 'Please upload a valid certificate of incorporation',
                    'incorporation_document_number.required' => 'Please enter a valid certificate of incorporation number',
                    'incorporation_date.required' => 'Please enter a valid date of incorporation',
                    'organization_pan_document.required' => 'Please upload a valid Organization PAN Card',
                    'organization_pan_number.required' => 'Please enter a valid Organization PAN Card number',
                    'aoa_moa_deed_document.required' => 'Please upload a valid AOA/MOA/Deed',
                ],
            );

            $session = TempEntityRegistration::where('session_token', $request->session_token)->first();
            if (!$session) {
                throw new ApiStatusZeroException('Invalid or expired session! Please start from the beginning.');
            }

            $organizationPanDocument = $request->organization_pan_document;
            if ($organizationPanDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $organizationPanDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid organization PAN card');
                }
            }

            $incorporationDocument = $request->incorporation_document;
            if ($incorporationDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $incorporationDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid certificate of incorporation');
                }
            }

            $aoaMoaDeedDocument = $request->aoa_moa_deed_document;
            if ($aoaMoaDeedDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $aoaMoaDeedDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid AOA/MOA/Deed');
                }
            }

            $addressProofDocument = $request->address_proof_document;

            if ($addressProofDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $addressProofDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid address proof document');
                }
            }

            $session->update([
                'organization_name' => $request->organization_name,
                'organization_pan_document' => $organizationPanDocument,
                'organization_pan_number' => $request->organization_pan_number,
                'incorporation_document' => $incorporationDocument,
                'incorporation_document_number' => $request->incorporation_document_number,
                'incorporation_date' => $request->incorporation_date,
                'aoa_moa_deed_document' => $aoaMoaDeedDocument,
                'aoa_moa_deed_document_number' => $request->aoa_moa_deed_document_number,
                'address_proof_document' => $addressProofDocument,
                'address_proof_document_number' => $request->address_proof_document_number,
                'address' => $request->address,
                'pincode' => $request->pincode,
                'area' => $request->area,
                'city' => $request->city,
                'state' => $request->state,
                'current_step' => 3,
            ]);

            $this->response['msg'] = 'Organization details saved successfully';
            $this->response['data'] = $session;
            return response()->json($this->response);
        });
    }

    // Step 4: Bank Account Details
    public function step4(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'bank_name' => 'required|string|max:255',
                'account_number' => 'required|min:8',
                'account_holder_name' => 'required|string|max:255',
                'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
                'branch_name' => 'required|string|max:255',
                'cancelled_cheque_document' => 'required',
                'cancelled_cheque_document_number' => 'required',
            ]);

            $session = TempEntityRegistration::where('session_token', $request->session_token)->first();
            if (!$session) {
                throw new ApiStatusZeroException('Invalid or expired session! Please start from the beginning.');
            }

            $cancelledChequeDocument = $request->cancelled_cheque_document;
            if ($cancelledChequeDocument) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $cancelledChequeDocument);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException('Please upload a valid cancelled cheque');
                }
            }

            $session->update([
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_holder_name' => $request->account_holder_name,
                'ifsc_code' => $request->ifsc_code,
                'branch_name' => $request->branch_name,
                'cancelled_cheque_document' => $cancelledChequeDocument,
                'cancelled_cheque_document_number' => $request->cancelled_cheque_document_number,
                'current_step' => 4,
            ]);

            $this->response['msg'] = 'Bank details saved successfully';
            $this->response['data'] = $session;
            return response()->json($this->response);
        });
    }

    // Step 5: Category Selection (for individuals only)
    public function step5(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'emergency_category_id' => 'required|exists:emergency_categories,id',
            ]);

            $session = TempEntityRegistration::where('session_token', $request->session_token)->first();
            if (!$session) {
                throw new ApiStatusZeroException('Invalid or expired session! Please start from the beginning.');
            }

            $otpVerification = OtpVerification::where('email', $session->email)->latest()->first();
            if (!$otpVerification || !$otpVerification->verified) {
                throw new ApiStatusZeroException('Invalid or expired OTP');
            }

            $otpVerification->delete();

            $session->update([
                'emergency_category_id' => $request->emergency_category_id,
                'current_step' => 5,
            ]);

            // create main record in entity_registrations table
            $entityRegistration = EntityRegistration::where('email', $session->email)->orWhere('mobile', $session->mobile)->first();
            if ($entityRegistration) {
                throw new ApiStatusZeroException('Registration already exists for this email or mobile');
            }

            $entityRegistration = EntityRegistration::create([
                'uid' => generateEntityUid(),
                'entity_type_id' => $session->entity_type_id,
                'organization_type_id' => $session->organization_type_id,
                'email' => $session->email,
                'mobile' => $session->mobile,
                'name' => $session->name,
                'email_verified' => true,
                'mobile_verified' => true,
                'id_proof_type_id' => $session->id_proof_type_id,
                'id_proof_document' => $session->id_proof_document,
                'id_proof_document_number' => $session->id_proof_document_number,
                'age_proof_type_id' => $session->age_proof_type_id,
                'age_proof_document' => $session->age_proof_document,
                'age_proof_document_number' => $session->age_proof_document_number,
                'dob' => $session->dob,
                'address_proof_type_id' => $session->address_proof_type_id,
                'address_proof_document' => $session->address_proof_document,
                'address_proof_document_number' => $session->address_proof_document_number,
                'address' => $session->address,
                'pincode' => $session->pincode,
                'area' => $session->area,
                'city' => $session->city,
                'state' => $session->state,
                'authorized_signatory_name' => $session->authorized_signatory_name,
                'authorized_signatory_pan_number' => $session->authorized_signatory_pan_number,
                'authorized_signatory_pan_document' => $session->authorized_signatory_pan_document,
                'organization_name' => $session->organization_name,
                'organization_pan_document' => $session->organization_pan_document,
                'organization_pan_number' => $session->organization_pan_number,
                'incorporation_document' => $session->incorporation_document,
                'incorporation_document_number' => $session->incorporation_document_number,
                'incorporation_date' => $session->incorporation_date,
                'aoa_moa_deed_document' => $session->aoa_moa_deed_document,
                'aoa_moa_deed_document_number' => $session->aoa_moa_deed_document_number,
                'emergency_category_id' => $session->emergency_category_id,
                'current_step' => 5,
                'verification_status' => 'pending_verification',
                'entity_registration_status_id' => EntityRegistrationStatus::PENDING,
            ]);

            EntityBankAccount::create([
                'entity_registration_id' => $entityRegistration->id,
                'bank_name' => $session->bank_name,
                'account_number' => $session->account_number,
                'account_holder_name' => $session->account_holder_name,
                'ifsc_code' => $session->ifsc_code,
                'branch_name' => $session->branch_name,
                'cancelled_cheque_document' => $session->cancelled_cheque_document,
                'cancelled_cheque_document_number' => $session->cancelled_cheque_document_number,
            ]);

            $session->delete();

            $entityRegistration = EntityRegistration::with('bankAccount')->find($entityRegistration->id);

            // Send email to user that registration is under review
            Mail::send(new RegistrationUnderReviewMail($entityRegistration, $entityRegistration->email, $entityRegistration->name ?? ($entityRegistration->organization_name ?? 'User')));

            $this->response['msg'] = 'Thank you. Your registration has been submitted and is under review. You will receive an email notification once your registration status is updated.';
            $this->response['data'] = $entityRegistration;
            return response()->json($this->response);
        });
    }

    // Get Registration Status
    public function getStatus($sessionToken)
    {
        return handleApiRequest(function () use ($sessionToken) {
            $session = TempEntityRegistration::where('session_token', $sessionToken)->first();

            if (!$session) {
                throw new ApiStatusZeroException('Invalid or expired session! Please start from the beginning.');
            }

            $this->response['data'] = [
                'session_token' => $session->session_token,
                'current_step' => $session->current_step,
            ];
            return response()->json($this->response);
        });
    }

    public function registrationEntityDetails(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $uid = $request->input('uid');
            $includeImagePaths = $request->input('include_image_paths', false); // Default to false
            
            $pages = EntityRegistration::with('entityType:id,name', 'organizationType:id,name,description', 'bankAccount:id,entity_registration_id,bank_name,account_number,account_holder_name,ifsc_code,branch_name', 'causeApplications:id,name,slug,uid,description,total_amount,raised_amount,thumbnail_image,photo,photos,short_description,deadline,latitude,qr_image_url,longitude,cause_application_status_id,entity_registration_id,approved_at,deadline,urgent_cause,is_closed,is_completed,is_utilized,published_to_impact,video')->selectRaw('id,uid,name,mobile,entity_type_id,organization_type_id,authorized_signatory_pan_number,authorized_signatory_name,email,dob,address,pincode,area,city,state,created_at,address_proof_document,address_proof_document_number,organization_name,entity_logo,entity_description,authorized_signatory_pan_document,organization_pan_document,incorporation_document,incorporation_document_number,incorporation_date,aoa_moa_deed_document,aoa_moa_deed_document_number,organization_pan_number')->where('uid', $uid)->first();

            if (!$pages) {
                throw new ApiStatusZeroException('Registration not found!');
            }

            // Hide image path attributes if not required
            if (!$includeImagePaths) {
                $pages->makeHidden([
                    'id_proof_path',
                    'age_proof_path',
                    'address_proof_path',
                    'organization_pan_path',
                    'incorporation_document_path',
                    'aoa_moa_deed_document_path',
                    'authorized_signatory_pan_document_path',
                    'organization_pan_document_path',
                   
                ]);
            }

            // Mask PAN numbers - show only last 3 characters, mask all others with *
            if ($pages->authorized_signatory_pan_number) {
                $pan = $pages->authorized_signatory_pan_number;
                if (strlen($pan) >= 3) {
                    $maskLength = strlen($pan) - 3;
                    $pages->authorized_signatory_pan_number = str_repeat('*', $maskLength) . substr($pan, -3);
                }
            }

            if ($pages->organization_pan_number) {
                $pan = $pages->organization_pan_number;
                if (strlen($pan) >= 3) {
                    $maskLength = strlen($pan) - 3;
                    $pages->organization_pan_number = str_repeat('*', $maskLength) . substr($pan, -3);
                }
            }

            // Mask IFSC code and account number - show only last 3 characters/digits, mask all others with *
            if ($pages->bankAccount) {
                if ($pages->bankAccount->ifsc_code) {
                    $ifsc = $pages->bankAccount->ifsc_code;
                    if (strlen($ifsc) >= 3) {
                        $maskLength = strlen($ifsc) - 3;
                        $pages->bankAccount->ifsc_code = str_repeat('*', $maskLength) . substr($ifsc, -3);
                    }
                }

                if ($pages->bankAccount->account_number) {
                    $accountNumber = $pages->bankAccount->account_number;
                    if (strlen($accountNumber) >= 3) {
                        $maskLength = strlen($accountNumber) - 3;
                        $pages->bankAccount->account_number = str_repeat('*', $maskLength) . substr($accountNumber, -3);
                    }
                }
            }

            $this->response['data'] = $pages;
            return response()->json($this->response);
        });
    }
    function updateDetails(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();

            $request->validate([
                'entity_logo' => 'required',
                'entity_description' => 'required|string|min:100',
            ]);

            $entityLogo = $request->entity_logo;
            $entityDescription = $request->entity_description;

            $entityRegistration = EntityRegistration::find($user->id);
            if (!$entityRegistration) {
                throw new ApiStatusZeroException('Registration not found!');
            }

            if ($entityLogo) {
                $moveRes = resizeAndMoveImage($entityLogo, 'uploads/entity-documents', 'entity_logo');
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
            }

            $entityRegistration->entity_logo = $entityLogo;
            $entityRegistration->entity_description = $entityDescription;
            $entityRegistration->save();

            $this->response['msg'] = 'Details updated successfully';
            $this->response['data'] = $entityRegistration;
            return response()->json($this->response);
        });
    }
}
