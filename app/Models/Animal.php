<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'ibadah_type',
        'type',
        'tag_label',
        'weight_kg',
        'age_months',
        'total_slots',
        'price_full',
        'price_per_slot',
        'status',

        // new ERD fields
        'owner_id',
        'livestock_type_id',
    ];

    /**
     * Animal belongs to an organization (masjid/NGO).
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Owner of the livestock (User).
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Type of livestock (cow, goat, etc.).
     */
    public function livestockType(): BelongsTo
    {
        return $this->belongsTo(LivestockType::class);
    }

    /**
     * Bookings linked to this animal (legacy flow).
     * You can keep this if old code still uses bookings.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Slots for this animal (new ERD: slots table).
     */
    public function slots(): HasMany
    {
        return $this->hasMany(Slot::class, 'livestock_id');
    }

    /**
     * Management records (who manages this livestock).
     */
    public function manages(): HasMany
    {
        return $this->hasMany(Manage::class, 'livestock_id');
    }

    /**
     * These “virtual” attributes will be added automatically
     * when the model is converted to array / JSON.
     */
    protected $appends = [
        'booked_slots',
        'remaining_slots',
        'is_fully_booked',
        // 'total_collected', // uncomment if you want it auto-appended too
    ];

    /**
     * Number of slots already booked, based on slots table.
     * Count any slot that is not "available".
     */
    public function getBookedSlotsAttribute(): int
    {
        $statuses = ['booked', 'paid', 'completed'];

        return $this->slots()
            ->whereIn('status', $statuses)
            ->count();
    }

    /**
     * Remaining slots = total_slots - booked_slots (never below 0).
     */
    public function getRemainingSlotsAttribute(): int
    {
        return max(0, (int) $this->total_slots - $this->booked_slots);
    }

    /**
     * True if no more slots left.
     */
    public function getIsFullyBookedAttribute(): bool
    {
        return $this->remaining_slots <= 0;
    }

    /**
     * Optional: total amount collected from this animal's slots.
     */
    public function getTotalCollectedAttribute(): float
    {
        return (float) $this->slots()->sum('accumulated_amount');
    }
}
