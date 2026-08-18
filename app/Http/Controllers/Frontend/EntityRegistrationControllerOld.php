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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EntityRegistrationControllerOld extends Controller
{
    // Step 1: Entity Type Selection
    public function step1(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'entity_type_id' => 'required|exists:entity_types,id',
                'name' => 'required',
                'mobile' => 'required',
                'email' => 'required|email',
            ]);

            $emailVerified = OtpVerification::where('email', $request->email)->latest()->first();
            $mobileVerified = OtpVerification::where('email', $request->mobile)->latest()->first();

            if (!$emailVerified || !$emailVerified->verified || now()->addMinutes(15)->greaterThan($emailVerified->created_at)) {
                throw new ApiStatusZeroException("Please verify your email first");
            }

            if (!$mobileVerified || !$mobileVerified->verified || now()->addMinutes(15)->greaterThan($mobileVerified->created_at)) {
                throw new ApiStatusZeroException("Please verify your mobile first");
            }

            // Check if registration already exists for this email/mobile
            $existing = EntityRegistration::where('email', $request->email)
                ->orWhere('mobile', $request->mobile)
                ->first();

            if ($existing) {
                $registration = $existing;
                $registration->update([
                    'entity_type_id' => $request->entity_type_id,
                    'current_step' => max(1, $registration->current_step),
                ]);
            } else {
                $registration = EntityRegistration::create([
                    'entity_type_id' => $request->entity_type_id,
                    'current_step' => 1,
                    'verification_status' => 'draft',
                ]);
            }

            // Create session if both email and mobile are verified
            $this->createSessionIfVerified($registration);

            // Refresh to get the session
            $registration->refresh();
            $registration->load('session');

            $this->response['data'] = [
                'registration_id' => $registration->id,
                'current_step' => $registration->current_step,
            ];

            $this->response['msg'] = 'Success';
            return response()->json($this->response);
        });
    }

    // Step 2: Basic Information & OTP Verification
    public function step2(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'registration_id' => 'required|exists:entity_registrations,id',
                'name' => 'required|string|max:255',
                'mobile' => 'required|digits:10|unique:entity_registrations,mobile,' . $request->registration_id,
                'email' => 'required|email|unique:entity_registrations,email,' . $request->registration_id,
            ]);

            $registration = EntityRegistration::findOrFail($request->registration_id);

            $registration->update([
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'current_step' => 2,
            ]);

            $this->response['data'] = [
                'registration_id' => $registration->id,
                'email_verified' => $registration->email_verified,
                'mobile_verified' => $registration->mobile_verified,
            ];
            $this->response['msg'] = 'Basic information saved successfully';
            return response()->json($this->response);
        });
    }

    // Send Email OTP
    public function sendEmailOtp(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
            ]);

            $otp = rand(100000, 999999);
            $expiresAt = now()->addMinutes(15);

            OtpVerification::updateOrCreate(
                ['email' => $request->email],
                [
                    'otp' => $otp,
                    'expires_at' => $expiresAt,
                    'verified' => false,
                ]
            );

            // Send OTP via email
            Mail::raw("Your OTP for email verification is: $otp. It is valid for 15 minutes.", function ($message) use ($request) {
                $message->to($request->email)
                    ->subject('Email Verification OTP');
            });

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

            $otpRecord = OtpVerification::where('email', $request->email)
                ->where('otp', $request->otp)
                ->where('expires_at', '>', now())
                ->first();

            if (!$otpRecord) {
                throw new ApiStatusZeroException("Invalid or expired OTP");
            }

            $otpRecord->update(['verified' => true]);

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

            // Store mobile OTP using email field (as per requirement)
            OtpVerification::updateOrCreate(
                ['email' => $request->mobile],
                [
                    'otp' => $otp,
                    'expires_at' => $expiresAt,
                    'verified' => false,
                ]
            );

            // In production, send SMS here. For now, we'll send email notification
            // You can integrate SMS gateway later
            $this->response['msg'] = 'OTP sent to mobile successfully';
            $this->response['data'] = ['otp' => $otp]; // Remove in production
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

            $otpRecord = OtpVerification::where('email', $request->mobile)
                ->where('otp', $request->otp)
                ->where('expires_at', '>', now())
                ->first();

            if (!$otpRecord) {
                throw new ApiStatusZeroException("Invalid or expired OTP");
            }

            $otpRecord->update(['verified' => true]);

            $this->response['msg'] = 'Mobile verified successfully';
            return response()->json($this->response);
        });
    }

    // Step 3: Document Uploads
    public function step3(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'registration_id' => 'required|exists:entity_registrations,id',
                'session_token' => 'required|exists:entity_registration_sessions,session_token',
            ]);

            $session = EntityRegistrationSession::where('session_token', $request->session_token)
                ->where('expires_at', '>', now())
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid or expired session'
                ], 401);
            }

            $registration = EntityRegistration::findOrFail($request->registration_id);

            // Update step
            $registration->update(['current_step' => 3]);

            $this->response['msg'] = 'Step 3 completed';
            $this->response['data'] = [
                'registration_id' => $registration->id,
                'current_step' => 3,
            ];
            return response()->json($this->response);
        });
    }

    // Upload Document
    public function uploadDocument(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'registration_id' => 'required|exists:entity_registrations,id',
                'session_token' => 'required|exists:entity_registration_sessions,session_token',
                'document_type_id' => 'required|exists:document_types,id',
                'document_purpose' => 'required|in:name,age,address,organization,authorized_signatory',
                'document' => 'required',
            ]);

            $session = EntityRegistrationSession::where('session_token', $request->session_token)
                ->where('expires_at', '>', now())
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid or expired session'
                ], 401);
            }

            $registration = EntityRegistration::findOrFail($request->registration_id);

            // Handle file upload
            $document = $request->document;
            if ($document) {
                $moveRes = moveImage('uploads/temp', 'uploads/entity-documents', $document);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException("Please upload a valid document");
                }
            }

            // Save document record
            $document = EntityDocument::create([
                'entity_registration_id' => $registration->id,
                'document_type_id' => $request->document_type_id,
                'document_purpose' => $request->document_purpose,
                'file_path' => 'uploads/entity-documents/' . $document,
                'file_name' => $document,
            ]);

            $this->response['msg'] = 'Document uploaded successfully';
            $this->response['data'] = $document;
            return response()->json($this->response);
        });
    }

    // Step 4: Bank Account Details
    public function step4(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'registration_id' => 'required|exists:entity_registrations,id',
                'session_token' => 'required|exists:entity_registration_sessions,session_token',
                'bank_name' => 'required|string|max:255',
                'account_number' => 'required|numeric|min:9|max:18',
                'account_holder_name' => 'required|string|max:255',
                'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
                'branch_name' => 'required|string|max:255',
            ]);

            $session = EntityRegistrationSession::where('session_token', $request->session_token)
                ->where('expires_at', '>', now())
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid or expired session'
                ], 401);
            }

            $registration = EntityRegistration::findOrFail($request->registration_id);

            // Update or create bank account
            EntityBankAccount::updateOrCreate(
                ['entity_registration_id' => $registration->id],
                [
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                    'account_holder_name' => $request->account_holder_name,
                    'ifsc_code' => strtoupper($request->ifsc_code),
                    'branch_name' => $request->branch_name,
                ]
            );

            $registration->update(['current_step' => 4]);

            $this->response['msg'] = 'Bank details saved successfully';
            $this->response['data'] = [
                'registration_id' => $registration->id,
                'current_step' => 4,
            ];
            return response()->json($this->response);
        });
    }

    // Step 5: Category Selection (for individuals only)
    public function step5(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'registration_id' => 'required|exists:entity_registrations,id',
                'session_token' => 'required|exists:entity_registration_sessions,session_token',
                'category_ids' => 'required|array',
                'category_ids.*' => 'exists:categories,id',
            ]);

            $session = EntityRegistrationSession::where('session_token', $request->session_token)
                ->where('expires_at', '>', now())
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid or expired session'
                ], 401);
            }

            $registration = EntityRegistration::findOrFail($request->registration_id);

            // Check if individual entity
            if ($registration->entityType->name !== 'Individual') {
                throw new ApiStatusZeroException("Category selection is only for individual entities");
            }

            // Sync categories
            $registration->categories()->sync($request->category_ids);

            $registration->update([
                'current_step' => 5,
                'verification_status' => 'pending_verification',
            ]);

            $this->response['msg'] = 'Registration completed successfully. Pending admin verification.';
            $this->response['data'] = [
                'registration_id' => $registration->id,
                'verification_status' => $registration->verification_status,
            ];
            return response()->json($this->response);
        });
    }

    // For Non-Individual entities - additional steps
    public function step3NonIndividual(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'registration_id' => 'required|exists:entity_registrations,id',
                'session_token' => 'required|exists:entity_registration_sessions,session_token',
                'authorized_signatory_name' => 'required|string|max:255',
                'organization_name' => 'required|string|max:255',
                'organization_type_id' => 'required|exists:organization_types,id',
                'date_of_incorporation' => 'nullable|date',
            ]);

            $session = EntityRegistrationSession::where('session_token', $request->session_token)
                ->where('expires_at', '>', now())
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid or expired session'
                ], 401);
            }

            $registration = EntityRegistration::findOrFail($request->registration_id);

            $registration->update([
                'authorized_signatory_name' => $request->authorized_signatory_name,
                'organization_name' => $request->organization_name,
                'organization_type_id' => $request->organization_type_id,
                'date_of_incorporation' => $request->date_of_incorporation,
                'current_step' => 3,
            ]);

            $this->response['msg'] = 'Organization details saved successfully';
            $this->response['data'] = [
                'registration_id' => $registration->id,
                'current_step' => 3,
            ];
            return response()->json($this->response);
        });
    }

    // Get Registration Status
    public function getStatus($sessionToken)
    {
        return handleApiRequest(function () use ($sessionToken) {
            $session = EntityRegistrationSession::where('session_token', $sessionToken)
                ->where('expires_at', '>', now())
                ->with('entityRegistration')
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid or expired session'
                ], 401);
            }

            $registration = $session->entityRegistration;

            $this->response['data'] = [
                'registration_id' => $registration->id,
                'current_step' => $registration->current_step,
                'verification_status' => $registration->verification_status,
                'email_verified' => $registration->email_verified,
                'mobile_verified' => $registration->mobile_verified,
            ];
            return response()->json($this->response);
        });
    }

    // Resume Registration
    public function resume($sessionToken)
    {
        return handleApiRequest(function () use ($sessionToken) {
            $session = EntityRegistrationSession::where('session_token', $sessionToken)
                ->where('expires_at', '>', now())
                ->with(['entityRegistration.entityType', 'entityRegistration.organizationType', 'entityRegistration.documents', 'entityRegistration.bankAccount', 'entityRegistration.categories'])
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid or expired session'
                ], 401);
            }

            $registration = $session->entityRegistration;

            $this->response['data'] = [
                'registration' => $registration,
                'current_step' => $registration->current_step,
            ];
            return response()->json($this->response);
        });
    }

    // Helper method to create session when both email and mobile are verified
    private function createSessionIfVerified(EntityRegistration $registration)
    {
        if ($registration->email_verified && $registration->mobile_verified) {
            // Check if session already exists
            $existingSession = EntityRegistrationSession::where('entity_registration_id', $registration->id)
                ->where('expires_at', '>', now())
                ->first();

            if (!$existingSession) {
                $sessionToken = Str::random(64);
                EntityRegistrationSession::create([
                    'entity_registration_id' => $registration->id,
                    'session_token' => $sessionToken,
                    'expires_at' => now()->addDays(30), // Session valid for 30 days
                ]);
                // Refresh the relationship
                $registration->load('session');
            }
        }
    }
}
