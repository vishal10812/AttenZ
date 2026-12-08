<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MobileDeviceRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $device;
    public $employee;
    public $operation;

    public function __construct($device, $employee, $operation = 'registered')
    {
        $this->device = $device;
        $this->employee = $employee;
        $this->operation = $operation;
    }

    public function build()
    {
        $subject = $this->operation === 'updated'
            ? 'Mobile Device Updated - Approval Required'
            : 'New Mobile Device Registration - Approval Required';

        return $this->subject($subject)
            ->view('emails.mobile_device_registration');
    }
}