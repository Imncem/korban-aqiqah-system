<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'name',
        'full_name',   // 👈 added so we can fill this column
        'phone',
        'email',
        'notes',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function animals()
    {
        return $this->belongsToMany(Animal::class, 'bookings')
            ->withPivot(['slots_booked', 'amount_paid', 'payment_status'])
            ->withTimestamps();
    }
}
