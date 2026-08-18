<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\EntityRegistration;

class RegistrationConfirmedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $entityRegistration;
    public $recipientEmail;
    public $recipientName;
    public $isAdmin;

    public function __construct(EntityRegistration $entityRegistration, $recipientEmail, $recipientName, $isAdmin = false)
    {
        $this->entityRegistration = $entityRegistration;
        $this->recipientEmail = $recipientEmail;
        $this->recipientName = $recipientName;
        $this->isAdmin = $isAdmin;
    }

    public function build()
    {
        $subject = $this->isAdmin 
            ? 'New User Registration Completed - Anchor Foundation'
            : 'Registration Confirmed - Welcome to Anchor Foundation';

        return $this->subject($subject)
                    ->to($this->recipientEmail)
                    ->view('emails.registration-confirmed')
                    ->with([
                        'recipientName' => $this->recipientName,
                        'userName' => $this->entityRegistration->name ?? $this->entityRegistration->organization_name ?? 'User',
                        'userEmail' => $this->entityRegistration->email,
                        'registeredAt' => $this->entityRegistration->created_at->format('d M Y'),
                        'isAdmin' => $this->isAdmin,
                    ]);
    }
}
