<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * EmailOtpToken Model
 * --------------------
 * Represents a one-time password record in the database.
 * Used for email verification and password reset flows.
 */
class EmailOtpToken extends Model
{
    // No updated_at column in this table
    const UPDATED_AT = null;

    protected $fillable = [
        'email',
        'otp',
        'type',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at'    => 'datetime',
    ];

    /**
     * Check if this OTP is still valid.
     * Valid = not expired AND not yet used.
     */
    public function isValid(): bool
    {
        return $this->expires_at->isFuture() && is_null($this->used_at);
    }
}