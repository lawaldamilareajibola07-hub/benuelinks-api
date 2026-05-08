<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_reference',
        'user_id',
        'trip_id',
        'branch_id',
        'passenger_name',
        'passenger_phone',
        'passenger_email',
        'next_of_kin_name',
        'next_of_kin_phone',
        'id_type',
        'id_number',
        'seats_booked',
        'seat_numbers',
        'total_amount',
        'status',
        'booking_type',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'seat_numbers'  => 'array',
        'cancelled_at'  => 'datetime',
        'total_amount'  => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}