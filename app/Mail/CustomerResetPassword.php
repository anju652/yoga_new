<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomerResetPassword extends Mailable
{
    use Queueable, SerializesModels;
 public $token;
    /**
     * Create a new message instance.
     */
    public function __construct($token)
    {
         $this->token = $token;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Customer Reset Password',
        );
    }

    /**
     * Get the message content definition.
     */
   
 public function build()
{
    return $this->subject('Reset Your Password')
                ->view('emails.customer_reset_password')
                ->with([
                    'token' => $this->token // ✅ Send token directly
                ]);
}

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
