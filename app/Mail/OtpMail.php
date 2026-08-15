<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * OtpMail
 * --------
 * The email sent to users containing their OTP code.
 * Used for both email verification and password reset.
 *
 * In development (MAIL_MAILER=log), you can find this email
 * in storage/logs/laravel.log — search for "OTP" or "verification".
 */
class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param string $otp  — the 6-digit OTP code
     * @param string $type — 'email_verification' or 'password_reset'
     */
    public function __construct(
        public string $otp,
        public string $type
    ) {}

    public function envelope(): Envelope
    {
        // Dynamic subject based on OTP type
        $subject = $this->type === 'email_verification'
            ? 'Your Hutah Email Verification Code'
            : 'Your Hutah Password Reset Code';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
        );
    }
}