<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Slot extends Model
{
    use HasFactory;

    protected $fillable = [
        'livestock_id',
        'slot_number',

        // assigned manager (User or Representative)
        'manager_id',
        'manager_type',

        // customer details
        'name',
        'email',
        'contact',

        // payment tracking
        'accumulated_amount',

        // open | pending | completed
        'status',
    ];

    protected $casts = [
        'accumulated_amount' => 'decimal:2',
    ];

    /**
     * Slot belongs to a livestock animal.
     */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class, 'livestock_id');
    }

    /**
     * The assigned manager.
     * Polymorphic: can be a User or Representative.
     */
    public function manager(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Slot can have multiple payments.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Helper: total paid so far.
     */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    /**
     * Helper: is the slot fully paid?
     * Full amount depends on livestock price per slot.
     */
    public function getIsFullyPaidAttribute(): bool
    {
        $price = $this->animal?->price_per_slot ?? 0;
        return $this->total_paid >= $price;
    }

    /**
     * Helper: amount remaining for the customer.
     */
    public function getBalanceAttribute(): float
    {
        $price = $this->animal?->price_per_slot ?? 0;
        return max(0, $price - $this->total_paid);
    }
}
