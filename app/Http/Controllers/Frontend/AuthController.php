<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\EntityRegistration;
use App\Models\EntityType;
use App\Models\OrganizationType;
use App\Models\OtpVerification;
use App\Models\TempEntityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\LoginOTPMail;

class AuthController extends Controller
{
    function sendOtp(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
            ]);

            $otp = rand(100000, 999999);
            $expiresAt = now()->addMinutes(15);

            $otpVerification = OtpVerification::create([
                'email' => $request->email,
                'otp' => $otp,
                'expires_at' => $expiresAt,
            ]);

            // Send OTP via email using queue
            Mail::to($request->email)->send(new LoginOTPMail($request->email, $otp));

            $this->response['msg'] = 'OTP sent successfully';
            $this->response['data'] = $otpVerification;
            return response()->json($this->response);
        });
    }

    function login(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|digits:6',
            ]);

            $otpVerification = OtpVerification::where('email', $request->email)->latest()->first();
            if (!$otpVerification) {
                throw new ApiStatusZeroException('Invalid OTP');
            }

            if (now()->greaterThan($otpVerification->expires_at) || $otpVerification->verified) {
                throw new ApiStatusZeroException('OTP expired');
            }

            if ($request->otp != config('constants.DEFAULT_OTP')) {
                if ($request->otp != $otpVerification->otp) {
                    throw new ApiStatusZeroException('Invalid OTP');
                }
            }

            $otpVerification->verified = true;
            $otpVerification->save();

            $entityRegistration = EntityRegistration::where('email', $request->email)->first();
            if (!$entityRegistration) {
                // throw new ApiStatusZeroException('Registration not found');
                // User doesn't exist or not approved - check/create temp registration
                $tempRegistration = TempEntityRegistration::where('email', $request->email)->first();

                if (!$tempRegistration) {
                    // Create new temp registration with Google data
                    $sessionToken = Str::random(64);
                    while (TempEntityRegistration::where('session_token', $sessionToken)->exists()) {
                        $sessionToken = Str::random(64);
                    }

                    // Get default entity type (Individual - ID 1) as placeholder
                    $defaultEntityType = EntityType::where('status', 1)->latest()->first();
                    if (!$defaultEntityType) {
                        throw new ApiStatusZeroException('No entity types available. Please contact support.');
                    }

                    // Get default organization type (first active one) as placeholder
                    $defaultOrgType = OrganizationType::where('status', 1)->first();

                    $tempRegistration = TempEntityRegistration::create([
                        'session_token' => $sessionToken,
                        'entity_type_id' => $defaultEntityType->id,
                        'organization_type_id' => $defaultOrgType?->id,
                        'email' => $request->email,
                        'email_verified' => true,
                        'current_step' => 0, // 0 means pre-step1 (before entity type selection)
                    ]);
                } else {
                    // Update existing temp registration with latest Google data
                    $tempRegistration->update([
                        'email_verified' => true,
                    ]);
                }

                $this->response['msg'] = 'Please complete your registration';
                $this->response['data'] = [
                    'session_token' => $tempRegistration->session_token,
                    'needs_registration' => true,
                    'current_step' => $tempRegistration->current_step,
                    'user' => [
                        'name' => $tempRegistration->name,
                        'email' => $tempRegistration->email,
                        'email_verified' => $tempRegistration->email_verified,
                    ],
                ];
                return response()->json($this->response);
            }

            // if ($entityRegistration->verification_status != 'approved') {
            //     throw new ApiStatusZeroException('Registration not approved');
            // }

            $entityRegistration->load([
                'entityType',
                'organizationType',
                'bankAccount',
                'entityEmergencyCategory',
                'idProofType',
                'ageProofType',
                'addressProofType',
                'entityRegistrationStatus',
                'entityCauseCategories.causeCategory'
            ]);

            $token = $entityRegistration->createToken('auth_token')->plainTextToken;

            $this->response['msg'] = 'Login successful';
            $this->response['data'] = [
                'access_token' => $token,
                'user' => $entityRegistration,
            ];
            return response()->json($this->response);
        });
    }

    function me(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();
            $entityRegistration = EntityRegistration::withCount(['causeApplications'])
                // ->where('verification_status', 'approved')
                ->find($user->id);

            if (!$entityRegistration) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Unauthorized',
                ], 401);
            };

            $entityRegistration->load([
                'entityType',
                'organizationType',
                'bankAccount.bankStatus',
                'entityEmergencyCategory',
                'idProofType',
                'ageProofType',
                'addressProofType',
                'entityRegistrationStatus',
                'documentVerificationStatus',
                'entityCauseCategories.causeCategory',
            ]);

            $this->response['data'] = $entityRegistration;
            return response()->json($this->response);
        });
    }

    function googleLogin(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'id_token' => 'required|string',
            ]);

            // Verify Google ID token
            try {
                $response = Http::get('https://oauth2.googleapis.com/tokeninfo', [
                    'id_token' => $request->id_token
                ]);

                if (!$response->successful()) {
                    throw new ApiStatusZeroException('Failed to verify Google token');
                }

                $googleUser = $response->json();

                if (!isset($googleUser['email']) || !isset($googleUser['email_verified']) || !$googleUser['email_verified']) {
                    throw new ApiStatusZeroException('Invalid Google token or email not verified');
                }
            } catch (\Exception $e) {
                if ($e instanceof ApiStatusZeroException) {
                    throw $e;
                }
                throw new ApiStatusZeroException('Failed to verify Google token: ' . $e->getMessage());
            }

            // Check if user is already registered and approved
            $entityRegistration = EntityRegistration::where('email', $googleUser['email'])->first();

            if ($entityRegistration) {
                // User exists and is approved - proceed with login
                if (isset($googleUser['name']) && $googleUser['name'] && $entityRegistration->name != $googleUser['name']) {
                    $entityRegistration->name = $googleUser['name'];
                    $entityRegistration->save();
                }

                if (!$entityRegistration->email_verified) {
                    $entityRegistration->email_verified = true;
                    $entityRegistration->save();
                }

                $entityRegistration->load([
                    'entityType',
                    'organizationType',
                    'bankAccount',
                    'entityEmergencyCategory',
                    'idProofType',
                    'ageProofType',
                    'addressProofType',
                    'entityRegistrationStatus',
                ]);

                $token = $entityRegistration->createToken('auth_token')->plainTextToken;

                $this->response['msg'] = 'Login successful';
                $this->response['data'] = [
                    'access_token' => $token,
                    'user' => $entityRegistration,
                    'needs_registration' => false,
                ];
                return response()->json($this->response);
            }

            if ($entityRegistration && $entityRegistration->verification_status == 'pending_verification') {
                throw new ApiStatusZeroException('Registration is pending. Please wait for approval.');
            }

            // User doesn't exist or not approved - check/create temp registration
            $tempRegistration = TempEntityRegistration::where('email', $googleUser['email'])->first();

            if (!$tempRegistration) {
                // Create new temp registration with Google data
                $sessionToken = Str::random(64);
                while (TempEntityRegistration::where('session_token', $sessionToken)->exists()) {
                    $sessionToken = Str::random(64);
                }

                // Get default entity type (Individual - ID 1) as placeholder
                $defaultEntityType = EntityType::where('status', 1)->latest()->first();
                if (!$defaultEntityType) {
                    throw new ApiStatusZeroException('No entity types available. Please contact support.');
                }

                // Get default organization type (first active one) as placeholder
                $defaultOrgType = OrganizationType::where('status', 1)->first();

                $otp = rand(100000, 999999);
                $expiresAt = now()->addMinutes(15);

                $otpVerification = new OtpVerification();
                $otpVerification->email = $googleUser['email'];
                $otpVerification->otp = $otp;
                $otpVerification->expires_at = $expiresAt;
                $otpVerification->verified = true;
                $otpVerification->save();

                $tempRegistration = TempEntityRegistration::create([
                    'session_token' => $sessionToken,
                    'entity_type_id' => $defaultEntityType->id,
                    'organization_type_id' => $defaultOrgType?->id,
                    'name' => $googleUser['name'] ?? null,
                    'email' => $googleUser['email'],
                    'email_verified' => true,
                    'current_step' => 0, // 0 means pre-step1 (before entity type selection)
                ]);
            } else {
                // Update existing temp registration with latest Google data
                $tempRegistration->update([
                    'name' => $googleUser['name'] ?? $tempRegistration->name,
                    'email_verified' => true,
                ]);
            }

            $this->response['msg'] = 'Please complete your registration';
            $this->response['data'] = [
                'session_token' => $tempRegistration->session_token,
                'needs_registration' => true,
                'current_step' => $tempRegistration->current_step,
                'user' => [
                    'name' => $tempRegistration->name,
                    'email' => $tempRegistration->email,
                    'email_verified' => $tempRegistration->email_verified,
                ],
            ];
            return response()->json($this->response);
        });
    }
}
