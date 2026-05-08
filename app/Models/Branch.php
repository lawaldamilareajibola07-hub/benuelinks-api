<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'state',
        'city',
        'address',
        'phone',
        'email',
        'manager_id',
        'opening_time',
        'closing_time',
        'is_active',
        'image',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function routes()
    {
        return $this->hasMany(Route::class, 'origin_branch_id');
    }

    public function charters()
    {
        return $this->hasMany(Charter::class);
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function staff()
    {
        return $this->hasMany(User::class);
    }
}