<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Email OTP Tokens Table
 * -----------------------
 * Stores the 6-digit OTP codes sent to users for email verification
 * and password reset. Each OTP is valid for 60 minutes and can
 * only be used once.
 *
 * WHY A SEPARATE TABLE?
 *   We do not store OTPs on the users table because:
 *   1. One user could request multiple OTPs (resend feature)
 *   2. We can cleanly expire and delete old OTPs
 *   3. Keeps the users table clean and focused
 *
 * USED FOR:
 *   - Email verification after registration
 *   - Password reset (replaces the default token link)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_otp_tokens', function (Blueprint $table) {

            $table->id();

            /*
            | email → the email address this OTP was sent to.
            | Indexed for fast lookups when verifying.
            | Not a foreign key — we want OTPs to survive even if
            | the user record is temporarily unavailable.
            */
            $table->string('email')->index();

            /*
            | otp → the 6-digit code e.g. "482910"
            | Stored as a string to preserve leading zeros.
            | e.g. "048291" would become 48291 as an integer.
            */
            $table->string('otp', 6);

            /*
            | type → what this OTP is for.
            | 'email_verification' → sent after registration
            | 'password_reset'     → sent from forgot password page
            */
            $table->enum('type', ['email_verification', 'password_reset']);

            /*
            | expires_at → when this OTP becomes invalid.
            | Set to now() + 60 minutes when created.
            | The OtpService checks this before accepting any OTP.
            */
            $table->timestamp('expires_at');

            /*
            | used_at → when the OTP was successfully used.
            | NULL = not yet used.
            | Set when the user enters the correct OTP.
            | A used OTP cannot be used again even if not expired.
            */
            $table->timestamp('used_at')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_otp_tokens');
    }
};