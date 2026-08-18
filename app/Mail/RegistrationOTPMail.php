<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationOTPMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $otp;
    public $email;

    public function __construct($email, $otp)
    {
        $this->email = $email;
        $this->otp = $otp;
    }

    public function build()
    {
        return $this->subject('Email Verification OTP - Anchor Foundation')
                    ->to($this->email)
                    ->view('emails.registration-otp')
                    ->with([
                        'otp' => $this->otp,
                    ]);
    }
}
