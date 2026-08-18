<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\CauseApplication;

class CauseStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $causeApplication;
    public $userEmail;
    public $userName;
    public $status;
    public $remarks;

    public function __construct(CauseApplication $causeApplication, $userEmail, $userName, $status, $remarks = null)
    {
        $this->causeApplication = $causeApplication;
        $this->userEmail = $userEmail;
        $this->userName = $userName;
        $this->status = $status;
        $this->remarks = $remarks;
    }

    public function build()
    {
        $subject = 'Cause Application ' . ucfirst($this->status) . ' - Anchor Foundation';

        return $this->subject($subject)
                    ->to($this->userEmail)
                    ->view('emails.cause-status')
                    ->with([
                        'userName' => $this->userName,
                        'causeTitle' => $this->causeApplication->name,
                        'status' => $this->status,
                        'remarks' => $this->remarks,
                    ]);
    }
}
