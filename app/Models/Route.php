<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'origin',
        'destination',
        'origin_branch_id',
        'destination_branch_id',
        'type',
        'base_fare',
        'estimated_duration',
        'distance_km',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'base_fare'  => 'decimal:2',
        'distance_km'=> 'decimal:2',
    ];

    public function originBranch()
    {
        return $this->belongsTo(Branch::class, 'origin_branch_id');
    }

    public function destinationBranch()
    {
        return $this->belongsTo(Branch::class, 'destination_branch_id');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}