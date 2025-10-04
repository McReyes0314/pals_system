<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PalsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $template;
    public $subject;

    /**
     * Create a new message instance.
     */
    public function __construct($template, $subject, $data = [])
    {
        $this->template = $template;
        $this->subject = $subject;
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->view($this->template)
                    ->subject($this->subject)
                    ->with($this->data);
    }

    /**
     * Send account activation email
     */
    public static function sendAccountActivation($userEmail, $userName = null)
    {
        $mail = new self(
            'mails.accountActivation',
            'PALS Account Verified',
            ['userName' => $userName]
        );
        
        return \Mail::to($userEmail)->send($mail);
    }

    /**
     * Send OTP verification email
     */
    public static function sendOtp($userEmail, $otp, $userName = null)
    {
        $mail = new self(
            'mails.otp',
            'PALS Email Verification',
            ['otp' => $otp, 'userName' => $userName]
        );
        
        return \Mail::to($userEmail)->send($mail);
    }

    /**
     * Send password reset email
     */
    public static function sendPasswordReset($userEmail, $otp, $userName = null)
    {
        $mail = new self(
            'mails.reset_passcode',
            'PALS Password Reset',
            ['pwdOtp' => $otp, 'userName' => $userName]
        );
        
        return \Mail::to($userEmail)->send($mail);
    }

    /**
     * Send session booking confirmation
     */
    public static function sendSessionBooking($userEmail, $sessionData, $userName = null)
    {
        $mail = new self(
            'mails.sessionBooking',
            'PALS Session Booking Confirmation',
            array_merge($sessionData, ['userName' => $userName])
        );
        
        return \Mail::to($userEmail)->send($mail);
    }

    /**
     * Send welcome email
     */
    public static function sendWelcome($userEmail, $userName = null)
    {
        $mail = new self(
            'mails.welcome',
            'Welcome to PALS!',
            ['userName' => $userName]
        );
        
        return \Mail::to($userEmail)->send($mail);
    }

    /**
     * Send registration pending admin review email
     */
    public static function sendRegistrationPending($userEmail, $userName = null)
    {
        $mail = new self(
            'mails.registrationPending',
            'Registration Under Review - PALS',
            ['userName' => $userName]
        );
        
        return \Mail::to($userEmail)->send($mail);
    }

    /**
     * Send admin account activation email
     */
    public static function sendAdminAccountActivation($userEmail, $userName = null)
    {
        $mail = new self(
            'mails.adminAccountActivation',
            'Admin Account Activated - PALS',
            ['userName' => $userName, 'userEmail' => $userEmail]
        );
        
        return \Mail::to($userEmail)->send($mail);
    }
}
