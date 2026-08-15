<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * -----------
 * Represents ALL users in the system — Super Admin, Landlords, and Tenants.
 * All three roles live in this single table, distinguished by the 'role' column.
 *
 * This model implements MustVerifyEmail — meaning Laravel will automatically
 * enforce email verification before a user can access protected routes.
 *
 * RELATIONSHIPS THIS MODEL HAS:
 *   As Landlord:
 *     - hasMany Property           → a landlord owns many properties
 *     - hasOne  BankAccount        → a landlord has one payout bank account
 *     - hasMany Lease (landlord)   → a landlord has many leases across properties
 *
 *   As Tenant:
 *     - hasMany RentalApplication  → a tenant submits many applications
 *     - hasMany Lease (tenant)     → a tenant can have leases over time
 *     - hasMany MaintenanceRequest → a tenant submits maintenance issues
 *     - hasMany Message (sent)     → messages sent by this user
 *     - hasMany Message (received) → messages received by this user
 *
 *   Referral (self-referencing):
 *     - belongsTo User (referrer)  → the user who referred this person
 *     - hasMany Referral           → referrals this user has made
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Fillable Fields
    |--------------------------------------------------------------------------
    | Only columns listed here can be mass-assigned.
    | Mass assignment means setting many fields at once, e.g:
    |   User::create($request->validated())
    | Any column NOT in this list is protected from mass assignment — good security.
    */
    protected $fillable = [
    'name',
    'email',
    'phone',
    'password',
    'role',
    'profile_photo',
    'date_of_birth',
    'national_id',
    'income_range',
    'current_address',
    'is_active',
    'is_banned',
    'referral_code',
    'referred_by',
    'email_verified_at', // CHANGE: added — required for OTP verification to save    
    'bank_name',
    'bank_account_number',
    'bank_account_name',
    'bank_code',

];

    /*
    |--------------------------------------------------------------------------
    | Hidden Fields
    |--------------------------------------------------------------------------
    | These columns are NEVER included when the model is converted to
    | an array or JSON (e.g. when returned from an API).
    | Password and remember_token must NEVER be exposed.
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    | Tells Laravel how to convert database values to PHP types automatically.
    | Without casts, everything from the DB comes back as a string.
    |
    | 'email_verified_at' → cast to Carbon datetime object
    | 'password'          → automatically hashed when set
    | 'is_active'         → cast to true/false boolean (not "1"/"0" string)
    | 'is_banned'         → cast to true/false boolean
    | 'date_of_birth'     → cast to Carbon date object
    */
    // AFTER — property syntax, reliable across all Laravel 12 versions
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
        'is_banned'         => 'boolean',
        'date_of_birth'     => 'date',
    ];

    /*
    |==========================================================================
    | ROLE HELPER METHODS
    |==========================================================================
    | Simple methods to check a user's role cleanly in controllers and views.
    | Instead of writing: if ($user->role === 'landlord') everywhere,
    | you write: if ($user->isLandlord()) — much more readable.
    */

    /**
     * Check if this user is a Super Admin.
     * Usage: $user->isAdmin() or Auth::user()->isAdmin()
     */
    public function isAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /**
     * Check if this user is a Landlord.
     * Usage: $user->isLandlord()
     */
    public function isLandlord(): bool
    {
        return $this->role === 'landlord';
    }

    /**
     * Check if this user is a Tenant.
     * Usage: $user->isTenant()
     */
    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }

    /**
     * Check if this user's account is in good standing.
     * An account is in good standing if it is active AND not banned.
     * Usage: if (!$user->isInGoodStanding()) { // block access }
     */
    public function isInGoodStanding(): bool
    {
        return $this->is_active && !$this->is_banned;
    }

    /**
     * Get the tenant's profile completeness score (0-100).
     * Used on property listings and application review pages.
     * Landlords see this score when reviewing tenant applications.
     *
     * Scoring breakdown (total = 100 points):
     *   Profile photo    → 20 points
     *   Phone number     → 20 points
     *   Date of birth    → 10 points
     *   National ID      → 25 points
     *   Income range     → 15 points
     *   Current address  → 10 points
     */
    public function getScreeningScore(): int
    {
        // Only tenants have a screening score
        if (!$this->isTenant()) {
            return 0;
        }

        $score = 0;

        if ($this->profile_photo)   $score += 20;
        if ($this->phone)           $score += 20;
        if ($this->date_of_birth)   $score += 10;
        if ($this->national_id)     $score += 25;
        if ($this->income_range)    $score += 15;
        if ($this->current_address) $score += 10;

        return $score;
    }

    /**
     * Get the screening score label and color for display in the UI.
     * Returns an array with 'label' and 'color' keys.
     *
     * Usage in Blade:
     *   @php $score = $tenant->getScreeningBadge() @endphp
     *   <span class="badge bg-{{ $score['color'] }}">{{ $score['label'] }}</span>
     */
    public function getScreeningBadge(): array
    {
        $score = $this->getScreeningScore();

        if ($score >= 80) {
            return ['label' => 'Strong Profile',      'color' => 'success'];
        } elseif ($score >= 50) {
            return ['label' => 'Incomplete Profile',  'color' => 'warning'];
        } else {
            return ['label' => 'Profile Needs Attention', 'color' => 'danger'];
        }
    }

    /**
     * Get the full URL to the user's profile photo.
     * Returns a default avatar placeholder if no photo is uploaded.
     *
     * Usage in Blade: <img src="{{ $user->getProfilePhotoUrl() }}">
     */
    public function getProfilePhotoUrl(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }

        // Default avatar using UI Avatars API — generates initials avatar
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
    }

    /*
    |==========================================================================
    | RELATIONSHIPS — AS LANDLORD
    |==========================================================================
    */

    /**
     * A landlord OWNS MANY properties.
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $landlord->properties → returns all properties
     *        $landlord->properties()->where('status', 'available')->get()
     */
    public function properties()
    {
        return $this->hasMany(Property::class, 'landlord_id');
    }

    /**
     * A landlord HAS ONE bank account for payouts.
     * RELATIONSHIP TYPE: One-to-One
     *
     * Usage: $landlord->bankAccount → returns the bank account or null
     */
    public function bankAccount()
    {
        return $this->hasOne(BankAccount::class, 'landlord_id');
    }

    /**
     * A landlord is a PARTY TO MANY leases (as the property owner).
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $landlord->landlordLeases → all leases where this user is landlord
     */
    public function landlordLeases()
    {
        return $this->hasMany(Lease::class, 'landlord_id');
    }

    /**
     * Landlord has many rent payments received across all their properties.
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $landlord->receivedPayments()->where('status', 'paid')->get()
     */
    public function receivedPayments()
    {
        return $this->hasMany(RentPayment::class, 'landlord_id');
    }

    /*
    |==========================================================================
    | RELATIONSHIPS — AS TENANT
    |==========================================================================
    */

    /**
     * A tenant SUBMITS MANY rental applications.
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $tenant->applications → all applications by this tenant
     *        $tenant->applications()->where('status', 'pending')->get()
     */
    public function applications()
    {
        return $this->hasMany(RentalApplication::class, 'tenant_id');
    }

    /**
     * A tenant is a PARTY TO MANY leases (as the occupant).
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $tenant->tenantLeases → all leases where this user is tenant
     *        $tenant->activeLease() → see helper method below
     */
    public function tenantLeases()
    {
        return $this->hasMany(Lease::class, 'tenant_id');
    }

    /**
     * Get the tenant's currently ACTIVE lease (if any).
     * A tenant should only have one active lease at a time.
     *
     * Usage: $tenant->activeLease() → returns Lease model or null
     */
    public function activeLease()
    {
        return $this->tenantLeases()->where('status', 'active')->first();
    }

    /**
     * A tenant SUBMITS MANY maintenance requests.
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $tenant->maintenanceRequests → all requests by this tenant
     */
    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'tenant_id');
    }

    /**
     * A tenant MAKES MANY rent payments.
     * RELATIONSHIP TYPE: One-to-Many
     *
     * Usage: $tenant->rentPayments → all payments made by this tenant
     */
    public function rentPayments()
    {
        return $this->hasMany(RentPayment::class, 'tenant_id');
    }

    /*
    |==========================================================================
    | RELATIONSHIPS — MESSAGING (Self-Referencing)
    |==========================================================================
    */

    /**
     * Messages SENT by this user.
     * RELATIONSHIP TYPE: One-to-Many (self-referencing on users table)
     *
     * Usage: $user->sentMessages → all messages this user sent
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Messages RECEIVED by this user.
     * RELATIONSHIP TYPE: One-to-Many (self-referencing on users table)
     *
     * Usage: $user->receivedMessages → all messages sent TO this user
     *        $user->receivedMessages()->where('is_read', false)->count()
     *        → gives unread message count for the nav badge
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /**
     * Count of unread messages — used for the navigation bar badge.
     * Usage: Auth::user()->unreadMessageCount()
     */
    public function unreadMessageCount(): int
    {
        return $this->receivedMessages()->where('is_read', false)->count();
    }

    /*
    |==========================================================================
    | RELATIONSHIPS — REFERRALS (Self-Referencing)
    |==========================================================================
    */

    /**
     * The user who referred THIS user to the platform.
     * RELATIONSHIP TYPE: Many-to-One (self-referencing)
     *
     * Usage: $user->referrer → returns the User who referred this person, or null
     */
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * All referrals THIS user has made to others.
     * RELATIONSHIP TYPE: One-to-Many (through referrals table)
     *
     * Usage: $user->referrals → all Referral records where this user is referrer
     */
    public function referrals()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    /*
    |==========================================================================
    | RELATIONSHIPS — DISPUTES
    |==========================================================================
    */

    /**
     * Disputes raised BY this user.
     * Usage: $user->raisedDisputes
     */
    public function raisedDisputes()
    {
        return $this->hasMany(Dispute::class, 'raised_by_id');
    }

    /**
     * Disputes raised AGAINST this user.
     * Usage: $user->disputesAgainstMe
     */
    public function disputesAgainstMe()
    {
        return $this->hasMany(Dispute::class, 'against_id');
    }
}