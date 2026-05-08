<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'plate_number',
        'name',
        'type',
        'capacity',
        'color',
        'year',
        'model',
        'status',
        'last_service_date',
        'next_service_date',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active'         => 'boolean',
        'last_service_date' => 'date',
        'next_service_date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function driver()
    {
        return $this->hasOne(Driver::class);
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