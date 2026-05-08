<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Charter extends Model
{
    use HasFactory;

    protected $fillable = [
        'charter_reference',
        'user_id',
        'branch_id',
        'vehicle_id',
        'driver_id',
        'client_name',
        'client_phone',
        'client_email',
        'organization',
        'pickup_location',
        'destination',
        'departure_date',
        'duration_hours',
        'passenger_count',
        'purpose',
        'vehicle_type',
        'quoted_amount',
        'deposit_amount',
        'status',
        'rejection_reason',
        'notes',
        'lpo_required',
        'lpo_number',
    ];

    protected $casts = [
        'departure_date'  => 'datetime',
        'quoted_amount'   => 'decimal:2',
        'deposit_amount'  => 'decimal:2',
        'lpo_required'    => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}