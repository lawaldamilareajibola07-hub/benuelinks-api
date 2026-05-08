<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'name',
        'phone',
        'seat_number',
        'id_type',
        'id_number',
        'boarded',
        'boarded_at',
    ];

    protected $casts = [
        'boarded'    => 'boolean',
        'boarded_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}