<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'branch_id',
        'license_number',
        'license_expiry',
        'nin',
        'guarantor_name',
        'guarantor_phone',
        'status',
        'total_trips',
        'rating',
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'rating'         => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function charters()
    {
        return $this->hasMany(Charter::class);
    }
}