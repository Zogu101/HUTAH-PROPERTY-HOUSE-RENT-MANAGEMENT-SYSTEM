<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * AdditionalInvoice Model
 * ------------------------
 * Represents a manual invoice raised by a landlord for extra charges
 * beyond regular rent. e.g. electricity bill, repair costs.
 *
 * RELATIONSHIPS:
 *   - belongsTo Lease           → invoice tied to one lease
 *   - belongsTo User (tenant)   → owed by one tenant
 *   - belongsTo User (landlord) → raised by one landlord
 */
class AdditionalInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'tenant_id',
        'landlord_id',
        'title',
        'amount',
        'due_date',
        'notes',
        'status',
        'paid_at',
        'payment_reference',
        'receipt_pdf_path',
    ];

    protected $casts = [
        'amount'   => 'decimal:2',
        'due_date' => 'date',
        'paid_at'  => 'datetime',
    ];

    public function isPaid(): bool   { return $this->status === 'paid'; }
    public function isUnpaid(): bool { return $this->status === 'unpaid'; }

    public function isOverdue(): bool
    {
        return $this->isUnpaid() && $this->due_date->isPast();
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }
}