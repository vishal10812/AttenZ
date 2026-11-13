<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgotPasswordOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function build()
    {
        return $this->subject('Forgot Password OTP')
            ->html(
                '<h2>Password Reset OTP</h2>
                <p>Your password reset OTP is:</p>
                <h1>' . e($this->otp) . '</h1>
                <p>Please do not share this OTP with anyone.</p>'
            );
    }
}