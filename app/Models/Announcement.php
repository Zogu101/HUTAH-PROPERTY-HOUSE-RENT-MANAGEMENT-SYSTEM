<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Announcement Model
 * -------------------
 * Represents a platform-wide message sent by the Super Admin
 * to landlords, tenants, or all users.
 *
 * RELATIONSHIP:
 *   belongsTo User (created_by_id) → written by one Super Admin
 */
class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by_id',
        'title',
        'body',
        'target_audience',
        'is_sent',
        'sent_at',
    ];

    protected $casts = [
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
    ];

    /**
     * Get a human-readable label for the target audience.
     * Usage in Blade: {{ $announcement->audienceLabel() }}
     */
    public function audienceLabel(): string
    {
        return match($this->target_audience) {
            'landlords' => 'All Landlords',
            'tenants'   => 'All Tenants',
            'all'       => 'Everyone',
            default     => 'Everyone',
        };
    }

    /** The Super Admin who created this announcement */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}