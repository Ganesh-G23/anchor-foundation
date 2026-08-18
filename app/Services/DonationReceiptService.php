<?php

namespace App\Services;

use App\Models\Donation;
use Illuminate\Support\Facades\Storage;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as Pdf;
use Illuminate\Support\Facades\Log;

class DonationReceiptService
{
    public function generateReceipt(Donation $donation)
    {
        try {
            // Load relationships if not already loaded
            if (!$donation->relationLoaded('causeApplication')) {
                $donation->load('causeApplication.entityRegistration');
            }
            if (!$donation->relationLoaded('initiative')) {
                $donation->load('initiative');
            }
            if (!$donation->relationLoaded('cause')) {
                $donation->load('cause');
            }
            
            // Get donation details
            $donationId = $donation->donation_number ?? $donation->id;
            $donationDate = $donation->created_at->format('d M Y');
            $paymentMethod = $donation->order_type == 1 ? 'Online Payment' : 'Offline Payment';
            $transactionId = $donation->donation_number ?? 'N/A';
            $donorName = $donation->donor_name ?? 'Anonymous';
            $donorContact = $donation->donor_contact ?? 'N/A';
            $donorEmail = $donation->donor_email ?? 'N/A';
            
            // Get donation amount (handle both old and new structures)
            $amount = $donation->donation_amount ?? $donation->amount ?? 0;
            $amountInWords = numberToWords(intval($amount));
            
            // Determine donation type and get related entity
            $donationType = 'General Donation';
            $causeName = 'General Donation';
            $beneficiaryEntity = 'N/A';
            
            if ($donation->donation_type_id == 1) {
                // Cause donation
                $donationType = 'Cause Donation';
                $causeApplication = $donation->causeApplication;
                if ($causeApplication) {
                    $causeName = $causeApplication->name;
                    $beneficiaryEntity = $causeApplication->entityRegistration->name ?? $causeApplication->entityRegistration->organization_name ?? 'N/A';
                }
            } elseif ($donation->donation_type_id == 2) {
                // Initiative donation
                $donationType = 'Initiative Donation';
                $initiative = $donation->initiative;
                if ($initiative) {
                    $causeName = $initiative->title;
                    $beneficiaryEntity = 'Anchor Foundation';
                }
            } elseif ($donation->donation_type_id == 4) {
                // Event donation
                $donationType = 'Event Donation';
                $event = $donation->event;
                if ($event) {
                    $causeName = $event->title;
                    $donationType = 'Event Donation';
                    $beneficiaryEntity = '';
                }
            }elseif ($donation->donation_type_id == 5) {
                // Donation Campaign
                $donationType = 'Donation Campaign';
                $donationCampaign = $donation->donationCampaign;
                if ($donationCampaign) {
                    $causeName = $donationCampaign->title;
                    $beneficiaryEntity = '';
                }
            }elseif ($donation->donation_type_id == 6) {
                // Zakat donation
                $donationType = 'Zakat Donation';
                $zakat = $donation->zakat;
                if ($zakat) {
                    $causeName = 'Zakat';
                    $beneficiaryEntity = '';
                }
            }
             else {
                // Fallback for old structure
                $causeApplication = $donation->causeApplication ?? $donation->cause;
                if ($causeApplication) {
                    $causeName = $causeApplication->name;
                    // Load entityRegistration if needed
                    if ($causeApplication->relationLoaded('entityRegistration')) {
                        $beneficiaryEntity = $causeApplication->entityRegistration->name ?? $causeApplication->entityRegistration->organization_name ?? 'N/A';
                    } else {
                        $beneficiaryEntity = $causeApplication->entityRegistration()->value('name') ?? $causeApplication->entityRegistration()->value('organization_name') ?? 'N/A';
                    }
                }
            }
            
            // Generate PDF
            $pdf = Pdf::loadView('pdf.donation-receipt', [
                'donationId' => $donationId,
                'donationDate' => $donationDate,
                'donationType' => $donationType,
                'paymentMethod' => $paymentMethod,
                'transactionId' => $transactionId,
                'donorName' => $donorName,
                'donorContact' => $donorContact,
                'donorEmail' => $donorEmail,
                'causeName' => $causeName,
                'beneficiaryEntity' => $beneficiaryEntity,
                'amount' => number_format($amount, 2),
                'amountInWords' => $amountInWords,
            ]);

            // Generate filename
            $filename = 'donation-receipt-' . $donationId . '-' . time() . '.pdf';
            $directory = 'uploads/donation-receipts';
            
            // Create directory if it doesn't exist
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            // Save PDF to storage
            $pdfPath = $directory . '/' . $filename;
            Storage::disk('public')->put($pdfPath, $pdf->output());
            
            // Return the storage path
            return [
                'success' => true,
                'path' => $pdfPath,
                'full_path' => Storage::disk('public')->path($pdfPath),
                'url' => Storage::disk('public')->url($pdfPath),
                'filename' => $filename,
            ];
        } catch (\Exception $e) {
            Log::error('Error generating donation receipt PDF', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    public function getReceiptPdfContent(Donation $donation)
    {
        try {
            // Get donation details (same as above)
            $donationId = $donation->donation_number ?? $donation->id;
            $donationDate = $donation->created_at->format('d M Y');
            $paymentMethod = $donation->order_type == 1 ? 'Online Payment' : 'Offline Payment';
            $transactionId = $donation->donation_number ?? 'N/A';
            $donorName = $donation->donor_name ?? 'Anonymous';
            $donorContact = $donation->donor_contact ?? 'N/A';
            $donorEmail = $donation->donor_email ?? 'N/A';
            
            $amount = $donation->donation_amount ?? $donation->amount ?? 0;
            $amountInWords = numberToWords(intval($amount));
            
            $donationType = 'General Donation';
            $causeName = 'General Donation';
            $beneficiaryEntity = 'N/A';
            
            if ($donation->donation_type_id == 1) {
                $donationType = 'Cause Donation';
                $causeApplication = $donation->causeApplication;
                if ($causeApplication) {
                    $causeName = $causeApplication->name;
                    $beneficiaryEntity = $causeApplication->entityRegistration->name ?? 'N/A';
                }
            } elseif ($donation->donation_type_id == 2) {
                $donationType = 'Initiative Donation';
                $initiative = $donation->initiative;
                if ($initiative) {
                    $causeName = $initiative->title;
                    $beneficiaryEntity = 'Anchor Foundation';
                }
            }
            elseif ($donation->donation_type_id == 4) {
                // Event donation
                $donationType = 'Event Donation';
                $event = $donation->event;
                if ($event) {
                    $causeName = $event->title;
                }
                $beneficiaryEntity = '';
            }elseif ($donation->donation_type_id == 5) {
                // Donation Campaign
                $donationType = 'Donation Campaign';
                $donationCampaign = $donation->donationCampaign;
                if ($donationCampaign) {
                    $causeName = $donationCampaign->title;
                    $beneficiaryEntity = '';
                }
            }elseif ($donation->donation_type_id == 6) {
                // Zakat donation
                $donationType = 'Zakat Donation';
                $zakat = $donation->zakat;
                if ($zakat) {
                    $causeName = 'Zakat';
                    $beneficiaryEntity = '';
                }
            } else {
                $causeApplication = $donation->causeApplication ?? $donation->cause;
                if ($causeApplication) {
                    $causeName = $causeApplication->name;
                    $beneficiaryEntity = $causeApplication->entityRegistration->name ?? 'N/A';
                }
            }
            
            $pdf = Pdf::loadView('pdf.donation-receipt', [
                'donationId' => $donationId,
                'donationDate' => $donationDate,
                'paymentMethod' => $paymentMethod,
                'transactionId' => $transactionId,
                'donorName' => $donorName,
                'donorContact' => $donorContact,
                'donorEmail' => $donorEmail,
                'donationType' => $donationType,
                'causeName' => $causeName,
                'beneficiaryEntity' => $beneficiaryEntity,
                'amount' => number_format($amount, 2),
                'amountInWords' => $amountInWords,
            ]);

            return $pdf->output();
        } catch (\Exception $e) {
            Log::error('Error generating donation receipt PDF content', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}
