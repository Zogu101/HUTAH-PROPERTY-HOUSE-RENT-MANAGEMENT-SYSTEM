<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

/**
 * ContactController
 * ------------------
 * Handles the public contact form submission.
 *
 * ROUTES:
 *   GET  /contact → shows the contact page (defined in web.php as a view route)
 *   POST /contact → send()  — processes and emails the contact form
 */
class ContactController extends Controller
{
    /**
     * Process the contact form and send an email to support.
     * Route: POST /contact
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name'  => ['required', 'string', 'max:50'],
            'email'      => ['required', 'email'],
            'subject'    => ['nullable', 'string', 'max:100'],
            'message'    => ['required', 'string', 'min:10'],
        ], [
            'message.min' => 'Please write a message of at least 10 characters.',
        ]);

        /*
        | Send the message to the support email address.
        | In development (MAIL_MAILER=log) this writes to storage/logs/laravel.log.
        | In production (MAIL_MAILER=smtp) this sends a real email.
        */
        try {
            Mail::raw(
                "New Contact Form Submission\n\n" .
                "From: {$validated['first_name']} {$validated['last_name']}\n" .
                "Email: {$validated['email']}\n" .
                "Subject: " . ($validated['subject'] ?? 'No subject') . "\n\n" .
                "Message:\n{$validated['message']}",
                function ($mail) use ($validated) {
                    $mail->to(config('mail.from.address', 'support@hutah.com'))
                         ->subject('Hutah Contact Form: ' . ($validated['subject'] ?? 'New Message'))
                         ->replyTo($validated['email'],
                             $validated['first_name'] . ' ' . $validated['last_name']);
                }
            );
        } catch (\Exception $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());
        }

        return redirect()->route('contact')
            ->with('success',
                'Your message has been sent! We\'ll get back to you within 24 hours.'
            );
    }
}