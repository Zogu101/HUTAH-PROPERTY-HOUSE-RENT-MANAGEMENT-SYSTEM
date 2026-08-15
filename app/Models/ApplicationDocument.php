<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * ApplicationDocument Model
 * --------------------------
 * Represents a supporting document uploaded with a rental application.
 * e.g. ID card, employment letter, utility bill, bank statement.
 *
 * RELATIONSHIP:
 *   belongsTo RentalApplication → One-to-Many (from application's side)
 *   One document BELONGS TO one application.
 */
class ApplicationDocument extends Model
{
    // No updated_at column in this table
    const UPDATED_AT = null;

    protected $fillable = [
        'application_id',
        'path',
        'original_name',
        'document_type',
    ];

    /**
     * Get the full public URL for this document.
     * Usage in Blade: <a href="{{ $doc->url }}">Download</a>
     *
     * ACCESSOR — adds a computed 'url' property to the model.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    /**
     * Get a human-readable label for the document type.
     * Usage in Blade: {{ $doc->typeLabel }}
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->document_type) {
            'id_card'           => 'ID Card',
            'employment_letter' => 'Employment Letter',
            'utility_bill'      => 'Utility Bill',
            'bank_statement'    => 'Bank Statement',
            default             => 'Document',
        };
    }

    /**
     * This document BELONGS TO one rental application.
     * RELATIONSHIP TYPE: Many-to-One
     * Usage: $document->application → returns the RentalApplication
     */
    public function application()
    {
        return $this->belongsTo(RentalApplication::class, 'application_id');
    }
}