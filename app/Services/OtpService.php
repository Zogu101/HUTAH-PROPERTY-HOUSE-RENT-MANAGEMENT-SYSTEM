<?php

namespace App\Services;

use App\Models\EmailOtpToken;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * OtpService
 * -----------
 * Handles all OTP generation, sending, and verification.
 *
 * WHY A SERVICE CLASS?
 *   We put this logic in a Service instead of a Controller because:
 *   1. It can be reused by multiple controllers (register, forgot password)
 *   2. Controllers stay thin — they only handle HTTP, not business logic
 *   3. Easy to test independently
 *
 * USAGE:
 *   $otpService = new OtpService();
 *
 *   // Send an OTP:
 *   $otpService->send('user@email.com', 'email_verification');
 *
 *   // Verify an OTP:
 *   $result = $otpService->verify('user@email.com', '482910', 'email_verification');
 *   if ($result['success']) { ... }
 */
class OtpService
{
    /*
    | How long (in minutes) before an OTP expires.
    | Your project scope says 60 minutes.
    */
    const EXPIRY_MINUTES = 60;

    /*
    | Maximum number of OTP requests per hour per email.
    | Your project scope says 3 resend requests per hour.
    */
    const MAX_REQUESTS_PER_HOUR = 3;

    /**
     * Generate a new OTP, save it, and send it by email.
     *
     * @param string $email — the recipient's email address
     * @param string $type  — 'email_verification' or 'password_reset'
     * @return array        — ['success' => bool, 'message' => string]
     */
    public function send(string $email, string $type): array
    {
        /*
        |----------------------------------------------------------------------
        | Rate Limiting Check
        |----------------------------------------------------------------------
        | Count how many OTPs have been sent to this email in the last hour.
        | If it is 3 or more, block the request to prevent abuse.
        */
        $recentCount = EmailOtpToken::where('email', $email)
            ->where('type', $type)
            ->where('created_at', '>=', Carbon::now()->subHour())
            ->count();

        if ($recentCount >= self::MAX_REQUESTS_PER_HOUR) {
            return [
                'success' => false,
                'message' => 'Too many OTP requests. Please wait before requesting another code.',
            ];
        }

        /*
        |----------------------------------------------------------------------
        | Generate OTP
        |----------------------------------------------------------------------
        | random_int() is cryptographically secure — much better than rand().
        | str_pad() ensures we always get 6 digits e.g. 048291, not 48291.
        */
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        /*
        |----------------------------------------------------------------------
        | Invalidate Previous OTPs
        |----------------------------------------------------------------------
        | Mark all previous unused OTPs for this email + type as expired.
        | This ensures only the latest OTP works — old ones are invalidated.
        */
        EmailOtpToken::where('email', $email)
            ->where('type', $type)
            ->whereNull('used_at')
            ->update(['expires_at' => Carbon::now()->subSecond()]);

        /*
        |----------------------------------------------------------------------
        | Save New OTP
        |----------------------------------------------------------------------
        | We save the OTP to the database BEFORE attempting to send the email.
        | This way, if the mail send fails, the OTP record still exists and
        | we can return a clear error — the user can try resending.
        */
        EmailOtpToken::create([
            'email'      => $email,
            'otp'        => $otp,
            'type'       => $type,
            'expires_at' => Carbon::now()->addMinutes(self::EXPIRY_MINUTES),
        ]);

        /*
        |----------------------------------------------------------------------
        | Send Email
        |----------------------------------------------------------------------
        | Wrapped in try/catch so a mail failure (wrong credentials, network
        | issue, Gmail blocking, etc.) does NOT crash the registration flow
        | with a 500 error.
        |
        | CHANGE FROM ORIGINAL:
        |   Before — Mail::send() was called with no error handling.
        |            Any mail error threw an unhandled exception → 500 page.
        |
        |   After  — Wrapped in try/catch. On failure we log the real error
        |            for debugging and return a friendly message to the user.
        */
        try {
            Mail::to($email)->queue(new OtpMail($otp, $type));
        } catch (\Exception $e) {
            /*
            | Log the real error so you can debug it in storage/logs/laravel.log
            | without exposing technical details to the user.
            */
            Log::error('OtpService: Failed to send OTP email', [
                'email' => $email,
                'type'  => $type,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'We could not send the verification email. Please check your email address and try again, or use the resend option.',
            ];
        }

        return [
            'success' => true,
            'message' => 'OTP sent successfully.',
        ];
    }

    /**
     * Verify an OTP entered by the user.
     *
     * @param string $email — the email address
     * @param string $otp   — the 6-digit code the user entered
     * @param string $type  — 'email_verification' or 'password_reset'
     * @return array        — ['success' => bool, 'message' => string]
     */
    public function verify(string $email, string $otp, string $type): array
    {
        /*
        |----------------------------------------------------------------------
        | Find the OTP Record
        |----------------------------------------------------------------------
        | Look for a matching, unused, non-expired OTP.
        | All three conditions must be true.
        */
        $record = EmailOtpToken::where('email', $email)
            ->where('otp', $otp)
            ->where('type', $type)
            ->whereNull('used_at')                    // Not already used
            ->where('expires_at', '>', Carbon::now()) // Not expired
            ->latest()
            ->first();

        if (!$record) {
            /*
            | Check if there IS a record but it is expired —
            | give a more helpful error message in that case.
            */
            $expiredRecord = EmailOtpToken::where('email', $email)
                ->where('otp', $otp)
                ->where('type', $type)
                ->whereNull('used_at')
                ->first();

            if ($expiredRecord) {
                return [
                    'success' => false,
                    'message' => 'This OTP has expired. Please request a new one.',
                ];
            }

            return [
                'success' => false,
                'message' => 'Invalid OTP. Please check the code and try again.',
            ];
        }

        /*
        |----------------------------------------------------------------------
        | Mark OTP as Used
        |----------------------------------------------------------------------
        | Once verified, mark it so it cannot be reused.
        | Even if not expired, a used OTP is permanently invalidated.
        */
        $record->update(['used_at' => Carbon::now()]);

        return [
            'success' => true,
            'message' => 'OTP verified successfully.',
        ];
    }

    /**
     * Clean up old OTP records.
     * Called by a scheduled job to keep the table lean.
     * Deletes OTPs older than 24 hours.
     */
    public function cleanup(): void
    {
        EmailOtpToken::where('created_at', '<', Carbon::now()->subDay())->delete();
    }
}