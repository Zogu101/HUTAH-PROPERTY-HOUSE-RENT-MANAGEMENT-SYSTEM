<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * BankAccount Model
 * ------------------
 * Stores a landlord's payout bank account details.
 *
 * RELATIONSHIP:
 *   belongsTo User (landlord) → One-to-One
 *   One bank account BELONGS TO one landlord.
 */
class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'landlord_id',
        'bank_name',
        'bank_code',
        'account_number',
        'account_name',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    /**
     * This bank account BELONGS TO one landlord.
     * RELATIONSHIP TYPE: One-to-One (from this side)
     * Usage: $bankAccount->landlord → returns the User (landlord)
     */
    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }
}