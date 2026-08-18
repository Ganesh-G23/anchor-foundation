<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactEnquiry;

class ContactEnquiryVisitorMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $contactEnquiry;

    public function __construct(ContactEnquiry $contactEnquiry)
    {
        $this->contactEnquiry = $contactEnquiry;
    }

    public function build()
    {
        return $this->subject('Thank You for Contacting Us - Anchor Foundation')
                    ->to($this->contactEnquiry->email)
                    ->view('emails.contact-enquiry-visitor')
                    ->with([
                        'name' => $this->contactEnquiry->name,
                        'messageContent' => $this->contactEnquiry->message,
                    ]);
    }
}
