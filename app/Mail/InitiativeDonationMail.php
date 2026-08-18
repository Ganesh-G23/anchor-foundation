<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Donation;

class InitiativeDonationMail extends Mailable implements ShouldQueue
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
        $initiative = \App\Models\OurInitiative::find($this->donation->donation_id);
        
        $subject = $this->isAdmin 
            ? 'New Donation Received for Initiative'
            : 'Thank You for Supporting Our Initiative - Anchor Foundation';

        return $this->subject($subject)
                    ->to($this->recipientEmail)
                    ->view('emails.initiative-donation')
                    ->with([
                        'recipientName' => $this->recipientName,
                        'initiativeTitle' => $initiative->title ?? 'Unknown Initiative',
                        'amount' => $this->donation->donation_amount,
                        'donorName' => $this->donation->donor_name,
                        'transactionId' => $this->donation->donation_number ?? 'N/A',
                        'isAdmin' => $this->isAdmin,
                    ]);
    }
}
