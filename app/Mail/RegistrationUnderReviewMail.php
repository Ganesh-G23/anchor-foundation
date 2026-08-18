<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\EntityRegistration;

class RegistrationUnderReviewMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $entityRegistration;
    public $recipientEmail;
    public $recipientName;

    public function __construct(EntityRegistration $entityRegistration, $recipientEmail, $recipientName)
    {
        $this->entityRegistration = $entityRegistration;
        $this->recipientEmail = $recipientEmail;
        $this->recipientName = $recipientName;
    }

    public function build()
    {
        return $this->subject('Registration Under Review - Anchor Foundation')
                    ->to($this->recipientEmail)
                    ->view('emails.registration-under-review')
                    ->with([
                        'recipientName' => $this->recipientName,
                        'userName' => $this->entityRegistration->name ?? $this->entityRegistration->organization_name ?? 'User',
                        'userEmail' => $this->entityRegistration->email,
                        'registrationId' => $this->entityRegistration->uid ?? 'N/A',
                        'submittedAt' => $this->entityRegistration->created_at->format('d M Y, h:i A'),
                    ]);
    }
}
