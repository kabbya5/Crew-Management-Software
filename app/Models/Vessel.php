<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vessel extends Model
{
    protected $fillable = [
        'name',
        'imo_number',
        'vessel_type',
        'flag',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
