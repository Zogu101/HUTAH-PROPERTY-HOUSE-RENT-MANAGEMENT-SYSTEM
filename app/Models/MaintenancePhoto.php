<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * MaintenancePhoto Model
 * -----------------------
 * A photo uploaded with a maintenance request.
 *
 * RELATIONSHIP:
 *   belongsTo MaintenanceRequest → One-to-Many (from request's side)
 */
class MaintenancePhoto extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'maintenance_request_id',
        'path',
        'original_name',
    ];

    /**
     * Get the full public URL for this photo.
     * Usage in Blade: <img src="{{ $photo->url }}">
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class, 'maintenance_request_id');
    }
}