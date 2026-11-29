<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CadetProgram extends Model
{
    protected $table = 'cadet_programs';

    protected $fillable = [
        'name',
        'city',
        'institute',
        'description',
        'capacity',
        'deck_seats',
        'engine_seats',
        'package_amount',
        'status',
    ];

    protected $casts = [
        'capacity'       => 'integer',
        'deck_seats'     => 'integer',
        'engine_seats'   => 'integer',
        'package_amount' => 'decimal:2',
    ];
}
