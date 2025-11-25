<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',

        // ERD FIELDS
        'organization_id',
        'role',       // owner | representative | staff
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * A user belongs to one organization.
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * A user may have a representative record.
     */
    public function representative()
    {
        return $this->hasOne(Representative::class);
    }

    /**
     * A user may manage many livestock through the `manages` table.
     */
    public function manages()
    {
        return $this->hasMany(Manage::class, 'user_id');
    }

    /**
     * Helper: Check if user is owner.
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * Helper: Check if user is a representative.
     */
    public function isRepresentative(): bool
    {
        return $this->role === 'representative';
    }

    /**
     * Helper: Check if user is staff.
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
}
