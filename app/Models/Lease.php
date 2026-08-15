<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * Lease Model
 * ------------
 * The central model for the tenancy side of the system.
 * Created automatically when a landlord approves a rental application.
 *
 * RELATIONSHIPS:
 *   - belongsTo Property                  → lease is for one property
 *   - belongsTo User (tenant)             → lease involves one tenant
 *   - belongsTo User (landlord)           → lease involves one landlord
 *   - belongsTo RentalApplication         → lease came from one application
 *   - hasMany RentPayment                 → lease generates many payment records
 *   - hasMany AdditionalInvoice           → lease can have extra charges
 *   - hasMany MaintenanceRequest          → issues reported during this lease
 *   - hasMany Message                     → conversations tied to this lease
 *   - hasOne LeaseTerminationRequest      → early termination request if any
 */
class Lease extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'tenant_id',
        'landlord_id',
        'application_id',
        'rent_amount',
        'rent_frequency',
        'caution_deposit',
        'caution_paid',
        'start_date',
        'end_date',
        'status',
        'terminated_at',
        'termination_reason',
        'pdf_path',
    ];

    protected $casts = [
        'rent_amount'     => 'decimal:2',
        'caution_deposit' => 'decimal:2',
        'caution_paid'    => 'boolean',
        'start_date'      => 'date',
        'end_date'        => 'date',
        'terminated_at'   => 'datetime',
    ];

    /*
    |==========================================================================
    | STATUS HELPER METHODS
    |==========================================================================
    */

    public function isActive(): bool      { return $this->status === 'active'; }
    public function isExpired(): bool     { return $this->status === 'expired'; }
    public function isTerminated(): bool  { return $this->status === 'terminated'; }

    /**
     * Check if this lease is expiring within a given number of days.
     * Used to send the 30-day expiry warning notifications.
     *
     * Usage: if ($lease->isExpiringSoon(30)) { // send warning }
     */
    public function isExpiringSoon(int $days = 30): bool
    {
        return $this->isActive()
            && $this->end_date->diffInDays(now()) <= $days
            && $this->end_date->isFuture();
    }

    /**
     * Get how many days are left until this lease expires.
     * Returns negative number if already expired.
     *
     * Usage in Blade: {{ $lease->daysUntilExpiry() }} days remaining
     */
    public function daysUntilExpiry(): int
    {
        return (int) now()->diffInDays($this->end_date, false);
    }

    /**
     * Calculate the next rent due date based on the last payment.
     * Used when creating the next payment record after one is paid.
     *
     * @param Carbon $fromDate — the date to calculate from
     * @return Carbon — the next due date
     */
    public function calculateNextDueDate(Carbon $fromDate): Carbon
    {
        return match($this->rent_frequency) {
            'monthly'     => $fromDate->copy()->addMonth(),
            'quarterly'   => $fromDate->copy()->addMonths(3),
            'bi_annually' => $fromDate->copy()->addMonths(6),
            'annually'    => $fromDate->copy()->addYear(),
            default       => $fromDate->copy()->addMonth(),
        };
    }

    /**
     * Calculate the lease end date from a given start date.
     * Standard Nigerian tenancy = 1 year from start.
     * For monthly: April 1 2025 → March 31 2026
     *
     * @param Carbon $startDate
     * @return Carbon
     */
    public static function calculateEndDate(Carbon $startDate): Carbon
    {
        // Standard 1 year lease, subtract 1 day so it ends the day before
        // the anniversary (April 1 start = March 31 end, not April 1 end)
        return $startDate->copy()->addYear()->subDay();
    }

    /**
     * Get the next unpaid rent payment record for this lease.
     * This is the payment the tenant currently owes.
     *
     * Usage: $lease->nextDuePayment()
     */
    public function nextDuePayment()
    {
        return $this->rentPayments()
            ->whereIn('status', ['unpaid', 'overdue'])
            ->orderBy('due_date', 'asc')
            ->first();
    }

    /**
     * Get a human-readable period label for a due date.
     * Used when creating rent payment records.
     *
     * e.g. monthly + April 1 2025    → "April 2025"
     *      quarterly + April 1 2025  → "Q2 2025"
     *      annually + April 1 2025   → "2025/2026"
     */
    public function generatePeriodLabel(Carbon $dueDate): string
    {
        return match($this->rent_frequency) {
            'monthly'     => $dueDate->format('F Y'),
            'quarterly'   => 'Q' . $dueDate->quarter . ' ' . $dueDate->year,
            'bi_annually' => $dueDate->format('M Y') . ' - ' . $dueDate->copy()->addMonths(6)->format('M Y'),
            'annually'    => $dueDate->year . '/' . ($dueDate->year + 1),
            default       => $dueDate->format('F Y'),
        };
    }

    /**
     * Get the download URL for the lease PDF.
     * Usage in Blade: <a href="{{ $lease->pdfUrl() }}">Download Lease</a>
     */
    public function pdfUrl(): ?string
    {
        return $this->pdf_path
            ? asset('storage/' . $this->pdf_path)
            : null;
    }

    /*
    |==========================================================================
    | RELATIONSHIPS
    |==========================================================================
    */

    /**
     * This lease is FOR one property.
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $lease->property → returns the Property
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * This lease involves one tenant.
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $lease->tenant → returns the User (tenant)
     */
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    /**
     * This lease involves one landlord.
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $lease->landlord → returns the User (landlord)
     */
    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    /**
     * This lease came from one approved application.
     * RELATIONSHIP TYPE: One-to-One (from this side)
     * Usage: $lease->application → returns the RentalApplication
     */
    public function application()
    {
        return $this->belongsTo(RentalApplication::class, 'application_id');
    }

    /**
     * This lease HAS MANY rent payment records.
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $lease->rentPayments → all payment records
     *        $lease->rentPayments()->where('status', 'paid')->get()
     *        $lease->rentPayments()->sum('amount_paid') → total collected
     */
    public function rentPayments()
    {
        return $this->hasMany(RentPayment::class);
    }

    /**
     * This lease HAS MANY additional invoices (extra charges).
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $lease->additionalInvoices → all extra invoices
     *        $lease->additionalInvoices()->where('status', 'unpaid')->get()
     */
    public function additionalInvoices()
    {
        return $this->hasMany(AdditionalInvoice::class);
    }

    /**
     * This lease HAS MANY maintenance requests.
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $lease->maintenanceRequests → all maintenance issues
     */
    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    /**
     * This lease HAS MANY messages (the conversation thread).
     * RELATIONSHIP TYPE: One-to-Many
     * Usage: $lease->messages()->orderBy('created_at')->get()
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * This lease MAY HAVE ONE early termination request.
     * RELATIONSHIP TYPE: One-to-One
     * Usage: $lease->terminationRequest → returns request or null
     */
    public function terminationRequest()
    {
        return $this->hasOne(LeaseTerminationRequest::class);
    }
}