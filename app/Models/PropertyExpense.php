<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * PropertyExpense Model
 * ----------------------
 * Records a landlord's out-of-pocket cost for a property.
 * Used to calculate net profit per property.
 *
 * RELATIONSHIPS:
 *   - belongsTo Property        → expense is FOR one property
 *   - belongsTo User (landlord) → expense RECORDED BY one landlord
 */
class PropertyExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'landlord_id',
        'title',
        'category',
        'amount',
        'expense_date',
        'receipt_path',
        'notes',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'expense_date' => 'date',
    ];

    /**
     * Get receipt download URL if one was uploaded.
     */
    public function receiptUrl(): ?string
    {
        return $this->receipt_path
            ? asset('storage/' . $this->receipt_path)
            : null;
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }
}