<?php

namespace App\Services;

use App\Models\SmsTemplate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class SmsService
{
    private $provider;
    private $apiKey;
    private $apiSecret;
    private $senderId;
    private $baseUrl;
    private $username;
    private $route;

    public function __construct()
    {
        $this->provider = config('services.sms.provider', env('SMS_PROVIDER', 'default'));
        $this->apiKey = config('services.sms.api_key', env('SMS_API_KEY'));
        $this->apiSecret = config('services.sms.api_secret', env('SMS_API_SECRET'));
        $this->senderId = config('services.sms.sender_id', env('SMS_SENDER_ID'));
        $this->baseUrl = config('services.sms.base_url', env('SMS_BASE_URL'));
        $this->username = config('services.sms.username', env('SMS_USERNAME'));
        $this->route = config('services.sms.route', env('SMS_ROUTE'));
    }

    /**
     * Send SMS using a template
     *
     * @param string $templateName Template name from database
     * @param string $phoneNumber Recipient phone number
     * @param array $variables Variables to replace in template (e.g., ['otp' => '1234', 'name' => 'John'])
     * @return array ['success' => bool, 'message' => string, 'data' => array]
     */
    public function sendTemplateSms(string $templateName, string $phoneNumber, array $variables = []): array
    {
        try {
            // Get template from database
            $template = SmsTemplate::active()->byName($templateName)->first();

            if (!$template) {
                throw new Exception("SMS template '{$templateName}' not found or inactive");
            }

            // Replace variables in template
            $message = $this->replaceVariables($template->template, $variables);

            // Validate phone number
            $phoneNumber = $this->formatPhoneNumber($phoneNumber);

            // Send SMS based on provider
            return $this->sendSms($phoneNumber, $message, $template);

        } catch (Exception $e) {
            Log::error('SMS sending failed', [
                'template' => $templateName,
                'phone' => $phoneNumber,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Send SMS directly without template
     *
     * @param string $phoneNumber Recipient phone number
     * @param string $message SMS message
     * @return array ['success' => bool, 'message' => string, 'data' => array]
     */
    public function sendDirectSms(string $phoneNumber, string $message): array
    {
        try {
            $phoneNumber = $this->formatPhoneNumber($phoneNumber);

            return $this->sendSms($phoneNumber, $message);

        } catch (Exception $e) {
            Log::error('Direct SMS sending failed', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Replace variables in template message
     *
     * @param string $template Template string with variables like {variable_name}
     * @param array $variables Array of variables ['variable_name' => 'value']
     * @return string Message with replaced variables
     */
    private function replaceVariables(string $template, array $variables): string
    {
        $message = $template;

        foreach ($variables as $key => $value) {
            $message = str_replace('{' . $key . '}', $value, $message);
        }

        // Check if any variables are left unreplaced
        if (preg_match('/\{([^}]+)\}/', $message, $matches)) {
            Log::warning('Unreplaced variables in SMS template', [
                'template' => $template,
                'missing_variables' => $matches[1],
                'provided_variables' => array_keys($variables),
            ]);
        }

        return $message;
    }

    /**
     * Format phone number (remove spaces, add country code if needed)
     *
     * @param string $phoneNumber
     * @return string Formatted phone number
     */
    private function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove all non-numeric characters except +
        $phoneNumber = preg_replace('/[^0-9+]/', '', $phoneNumber);

        // If no country code, assume it's needed (you can customize this)
        if (!str_starts_with($phoneNumber, '+')) {
            // Add default country code if not present (customize as needed)
            // For India, you might want to add +91
            // $phoneNumber = '+91' . $phoneNumber;
        }

        return $phoneNumber;
    }

    /**
     * Send SMS based on provider
     *
     * @param string $phoneNumber
     * @param string $message
     * @param SmsTemplate|null $template
     * @return array
     */
    private function sendSms(string $phoneNumber, string $message, ?SmsTemplate $template = null): array
    {
        switch (strtolower($this->provider)) {
            case 'twilio':
                return $this->sendViaTwilio($phoneNumber, $message, $template);

            case 'msg91':
                return $this->sendViaMsg91($phoneNumber, $message, $template);

            case 'aws':
            case 'sns':
                return $this->sendViaAwsSns($phoneNumber, $message, $template);

            case 'textlocal':
                return $this->sendViaTextLocal($phoneNumber, $message, $template);

            case 'takesolution':
                return $this->sendViaTakeSolution($phoneNumber, $message, $template);

            default:
                return $this->sendViaDefault($phoneNumber, $message, $template);
        }
    }

    /**
     * Send SMS via Twilio
     */
    private function sendViaTwilio(string $phoneNumber, string $message, ?SmsTemplate $template): array
    {
        $accountSid = $this->apiKey;
        $authToken = $this->apiSecret;
        $from = $this->senderId;

        if (!$accountSid || !$authToken || !$from) {
            throw new Exception('Twilio credentials not configured');
        }

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json";

        $response = Http::asForm()->withBasicAuth($accountSid, $authToken)->post($url, [
            'From' => $from,
            'To' => $phoneNumber,
            'Body' => $message,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return [
                'success' => true,
                'message' => 'SMS sent successfully',
                'data' => [
                    'sid' => $data['sid'] ?? null,
                    'status' => $data['status'] ?? null,
                ],
            ];
        }

        throw new Exception('Twilio API error: ' . ($response->json()['message'] ?? 'Unknown error'));
    }

    /**
     * Send SMS via MSG91
     */
    private function sendViaMsg91(string $phoneNumber, string $message, ?SmsTemplate $template): array
    {
        if (!$this->apiKey || !$this->senderId) {
            throw new Exception('MSG91 credentials not configured');
        }

        $url = $this->baseUrl ?: 'https://control.msg91.com/api/v5/flow/';

        $payload = [
            'template_id' => $template?->template_id,
            'sender' => $this->senderId,
            'short_url' => '0',
            'mobiles' => $phoneNumber,
        ];

        // If template has variables, add them to payload
        if ($template && $template->variables) {
            foreach ($template->variables as $var) {
                // Extract variable value from message (this is a simplified approach)
                // In real MSG91, you'd pass variables separately
                $payload['variables_values'] = $message;
            }
        } else {
            $payload['message'] = $message;
        }

        $response = Http::withHeaders([
            'authkey' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($url, $payload);

        if ($response->successful()) {
            return [
                'success' => true,
                'message' => 'SMS sent successfully',
                'data' => $response->json(),
            ];
        }

        throw new Exception('MSG91 API error: ' . ($response->json()['message'] ?? 'Unknown error'));
    }

    /**
     * Send SMS via AWS SNS
     */
    private function sendViaAwsSns(string $phoneNumber, string $message, ?SmsTemplate $template): array
    {
        // AWS SNS requires AWS SDK
        // This is a placeholder - you'll need to install aws/aws-sdk-php
        throw new Exception('AWS SNS integration requires AWS SDK. Please install aws/aws-sdk-php package.');
    }

    /**
     * Send SMS via TextLocal
     */
    private function sendViaTextLocal(string $phoneNumber, string $message, ?SmsTemplate $template): array
    {
        if (!$this->apiKey || !$this->senderId) {
            throw new Exception('TextLocal credentials not configured');
        }

        $url = $this->baseUrl ?: 'https://api.textlocal.in/send/';

        $response = Http::asForm()->post($url, [
            'apikey' => $this->apiKey,
            'sender' => $this->senderId,
            'numbers' => $phoneNumber,
            'message' => $message,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            if (isset($data['status']) && $data['status'] === 'success') {
                return [
                    'success' => true,
                    'message' => 'SMS sent successfully',
                    'data' => $data,
                ];
            }
        }

        throw new Exception('TextLocal API error: ' . ($response->json()['errors'][0]['message'] ?? 'Unknown error'));
    }

    /**
     * Send SMS via TakeSolution API
     */
    private function sendViaTakeSolution(string $phoneNumber, string $message, ?SmsTemplate $template): array
    {
        if (!$this->username || !$this->apiKey || !$this->senderId || !$this->route) {
            throw new Exception('TakeSolution SMS credentials not configured. Please set SMS_USERNAME, SMS_API_KEY, SMS_SENDER_ID, and SMS_ROUTE in your .env file.');
        }

        $url = $this->baseUrl ?: 'https://sms1.takesolution.co.in/api.php';

        // Remove + from phone number if present (API might not accept it)
        $mobile = str_replace('+', '', $phoneNumber);

        $response = Http::withOptions([
            'verify' => false,
        ])->get($url, [
            'username' => $this->username,
            'apikey' => $this->apiKey,
            'senderid' => $this->senderId,
            'route' => $this->route,
            'mobile' => $mobile,
            'text' => $message,
        ]);

        if ($response->successful()) {
            $responseBody = $response->body();

            // Check response - TakeSolution API typically returns success message
            // You may need to adjust this based on actual API response format
            if (stripos($responseBody, 'success') !== false || stripos($responseBody, 'sent') !== false) {
                return [
                    'success' => true,
                    'message' => 'SMS sent successfully',
                    'data' => [
                        'response' => $responseBody,
                        'phone' => $mobile,
                    ],
                ];
            }

            // If response doesn't indicate success, log and return error
            Log::warning('TakeSolution API response', [
                'response' => $responseBody,
                'phone' => $mobile,
            ]);

            throw new Exception('TakeSolution API error: ' . $responseBody);
        }

        throw new Exception('TakeSolution API request failed: HTTP ' . $response->status());
    }

    /**
     * Default SMS sending (logs the message - useful for development)
     */
    private function sendViaDefault(string $phoneNumber, string $message, ?SmsTemplate $template): array
    {
        // In development, just log the SMS
        Log::info('SMS would be sent', [
            'phone' => $phoneNumber,
            'message' => $message,
            'template' => $template?->name,
        ]);

        // You can customize this to use your default SMS provider
        return [
            'success' => true,
            'message' => 'SMS logged (development mode)',
            'data' => [
                'phone' => $phoneNumber,
                'message' => $message,
            ],
        ];
    }
}
