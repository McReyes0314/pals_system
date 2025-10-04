<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendResetOtp extends Mailable
{
    use Queueable, SerializesModels;

    public $pwdOtp;
    public $userName;

    public function __construct($pwdOtp, $userName = null)
    {
        $this->pwdOtp = $pwdOtp;
        $this->userName = $userName;
    }

    public function build(){
        return $this->subject("PALS Password Reset")
                    ->view('mails.reset_passcode')
                    ->with(['pwdOtp' => $this->pwdOtp, 'userName' => $this->userName]);
    }
}