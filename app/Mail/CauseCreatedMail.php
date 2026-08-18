<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\CauseApplication;

class CauseCreatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $causeApplication;
    public $recipientEmail;
    public $recipientName;
    public $isAdmin;

    public function __construct(CauseApplication $causeApplication, $recipientEmail, $recipientName, $isAdmin = false)
    {
        $this->causeApplication = $causeApplication;
        $this->recipientEmail = $recipientEmail;
        $this->recipientName = $recipientName;
        $this->isAdmin = $isAdmin;
    }

    public function build()
    {
        $subject = $this->isAdmin 
            ? 'New Cause Application - Review Required'
            : 'Cause Application Received - Anchor Foundation';

        return $this->subject($subject)
                    ->to($this->recipientEmail)
                    ->view('emails.cause-created')
                    ->with([
                        'recipientName' => $this->recipientName,
                        'causeTitle' => $this->causeApplication->name,
                        'targetAmount' => $this->causeApplication->amount,
                        'createdBy' => $this->causeApplication->entityRegistration->name ?? 'Unknown',
                        'isAdmin' => $this->isAdmin,
                    ]);
    }
}
