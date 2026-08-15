<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * RentPayment Model
 * ------------------
 * Represents a single rent payment record.
 * Records are created automatically by the system based on lease terms.
 *
 * RELATIONSHIPS:
 *   - belongsTo Lease           → payment belongs to one lease
 *   - belongsTo User (tenant)   → payment made by one tenant
 *   - belongsTo User (landlord) → payment received by one landlord
 */
class RentPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'tenant_id',
        'landlord_id',
        'amount_due',
        'penalty_amount',
        'service_fee',
        'amount_paid',
        'due_date',
        'period_label',
        'status',
        'paid_at',
        'payment_gateway',
        'payment_reference',
        'receipt_pdf_path',
    ];

    protected $casts = [
        'amount_due'     => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'service_fee'    => 'decimal:2',
        'amount_paid'    => 'decimal:2',
        'due_date'       => 'date',
        'paid_at'        => 'datetime',
    ];

    /*
    |==========================================================================
    | STATUS HELPER METHODS
    |==========================================================================
    */

    public function isPaid(): bool          { return $this->status === 'paid'; }
    public function isOverdue(): bool       { return $this->status === 'overdue'; }
    public function isUnpaid(): bool        { return $this->status === 'unpaid'; }

    /**
     * How many days overdue is this payment?
     * Returns 0 if not overdue.
     */
    public function daysOverdue(): int
    {
        if (!$this->isOverdue()) return 0;
        return (int) $this->due_date->diffInDays(now());
    }

    /**
     * Get the total amount the tenant must pay right now.
     * = base rent + any penalty + service fee
     */
    public function totalDue(): float
    {
        return (float) $this->amount_due
             + (float) $this->penalty_amount
             + (float) $this->service_fee;
    }

    /**
     * Get Bootstrap badge color for payment status.
     * Usage in Blade: <span class="badge bg-{{ $payment->statusColor() }}">
     */
    public function statusColor(): string
    {
        return match($this->status) {
            'paid'           => 'success',
            'unpaid'         => 'secondary',
            'overdue'        => 'danger',
            'partially_paid' => 'warning',
            default          => 'secondary',
        };
    }

    /**
     * Get receipt download URL.
     * Usage in Blade: <a href="{{ $payment->receiptUrl() }}">Download Receipt</a>
     */
    public function receiptUrl(): ?string
    {
        return $this->receipt_pdf_path
            ? asset('storage/' . $this->receipt_pdf_path)
            : null;
    }

    /*
    |==========================================================================
    | RELATIONSHIPS
    |==========================================================================
    */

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