<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'representative_id',
        'livestock_id',
        'slot_id',
    ];

    /**
     * The system user assigned to manage something.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The external representative (wakil) assigned to manage something.
     */
    public function representative()
    {
        return $this->belongsTo(Representative::class);
    }

    /**
     * The livestock (animal) being managed.
     */
    public function livestock()
    {
        return $this->belongsTo(Animal::class, 'livestock_id');
    }

    /**
     * A specific slot being managed (optional).
     */
    public function slot()
    {
        return $this->belongsTo(Slot::class);
    }
}
