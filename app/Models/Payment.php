<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'slot_id',
        'amount',
        'payment_ref',
        'paid_at',
    ];

    /**
     * Cast important fields.
     */
    protected $casts = [
        'amount'  => 'float',
        'paid_at' => 'datetime',
    ];

    /**
     * A payment belongs to a slot.
     */
    public function slot()
    {
        return $this->belongsTo(Slot::class);
    }

    /**
     * Optional helper: Check if payment is completed.
     */
    public function isPaid(): bool
    {
        return ! is_null($this->paid_at);
    }

    /**
     * Optional helper: Format the date for display.
     */
    public function getPaidAtFormattedAttribute(): ?string
    {
        return $this->paid_at?->format('d M Y, h:i A');
    }
}
