<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'animal_id',
        'participant_id',
        'slots_booked',      // rename if your column name is different
        'amount_paid',
        'payment_status',    // e.g. unpaid / paid / partial
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }
}
