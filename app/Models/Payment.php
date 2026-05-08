<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'charter_id',
        'user_id',
        'reference',
        'amount',
        'method',
        'status',
        'paystack_reference',
        'metadata',
        'paid_at',
    ];

    protected $casts = [
        'amount'   => 'decimal:2',
        'metadata' => 'array',
        'paid_at'  => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function charter()
    {
        return $this->belongsTo(Charter::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}