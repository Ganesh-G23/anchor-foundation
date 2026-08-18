<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactEnquiry;

class ContactEnquiryAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $contactEnquiry;
    public $recipientEmail;
    public $recipientName;

    public function __construct(ContactEnquiry $contactEnquiry, $recipientEmail, $recipientName)
    {
        $this->contactEnquiry = $contactEnquiry;
        $this->recipientEmail = $recipientEmail;
        $this->recipientName = $recipientName;
    }

    public function build()
    {
        return $this->subject('New Contact Enquiry - Anchor Foundation')
                    ->to($this->recipientEmail)
                    ->view('emails.contact-enquiry-admin')
                    ->with([
                        'name' => $this->contactEnquiry->name,
                        'email' => $this->contactEnquiry->email,
                        'phone' => $this->contactEnquiry->phone,
                        'submittedAt' => $this->contactEnquiry->created_at->format('d M Y, h:i A'),
                        'messageContent' => $this->contactEnquiry->message,
                    ]);
    }
}
