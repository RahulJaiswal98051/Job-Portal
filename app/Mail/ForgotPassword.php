<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgotPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $email;
    public $token;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email, $token)
    {
        $this->email = $email;
        $this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $resetUrl = route('reset-password', ['token' => $this->token]);
        
        return $this->subject('Password Reset ')
            ->view('email.resetPasswordlink')
            ->with([
                'email' => $this->email,
                'token' => $this->token,
                'resetUrl' => $resetUrl
            ]);
    }
}
