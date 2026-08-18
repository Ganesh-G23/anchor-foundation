<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Donation;

class CauseDonationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $donation;
    public $recipientEmail;
    public $recipientName;
    public $isAdmin;

    public function __construct(Donation $donation, $recipientEmail, $recipientName, $isAdmin = false)
    {
        $this->donation = $donation;
        $this->recipientEmail = $recipientEmail;
        $this->recipientName = $recipientName;
        $this->isAdmin = $isAdmin;
    }

    public function build()
    {
        // Handle both old and new donation model structures
        $donationId = $this->donation->donation_id ?? $this->donation->cause_application_id ?? null;
        $causeApplication = \App\Models\CauseApplication::find($donationId);
        
        // Support both donation_amount (new) and amount (old) fields
        $amount = $this->donation->donation_amount ?? $this->donation->amount ?? 0;
        
        $subject = $this->isAdmin 
            ? 'New Donation Received for Cause'
            : 'Thank You for Your Donation - Anchor Foundation';

        return $this->subject($subject)
                    ->to($this->recipientEmail)
                    ->view('emails.cause-donation')
                    ->with([
                        'recipientName' => $this->recipientName,
                        'causeTitle' => $causeApplication->name ?? 'Unknown Cause',
                        'amount' => $amount,
                        'donorName' => $this->donation->donor_name,
                        'transactionId' => $this->donation->donation_number ?? 'N/A',
                        'isAdmin' => $this->isAdmin,
                    ]);
    }
}
