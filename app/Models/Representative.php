<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Representative extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'contact',
    ];

    /**
     * The user account linked to this representative (optional).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Management records where this representative is involved.
     */
    public function manages()
    {
        return $this->hasMany(Manage::class, 'representative_id');
    }
}
