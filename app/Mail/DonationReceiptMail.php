<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Donation;

class DonationReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $donation;

    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    public function build()
    {
        return $this->subject('Your Donation Receipt')
                    ->view('emails.donation_receipt')
                    ->with([
                        'donorName' => $this->donation->donor_name,
                        'amount' => $this->donation->amount,
                        'donationId' => $this->donation->donation_number,
                        'causeName' => $this->donation->cause->title ?? 'General Donation',
                        'date' => $this->donation->created_at->format('d M Y'),
                    ]);
    }
}
