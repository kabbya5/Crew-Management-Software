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
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'capacity'       => 'integer',
        'deck_seats'     => 'integer',
        'engine_seats'   => 'integer',
        'package_amount' => 'decimal:2',
        'start_date'     => 'date',
        'end_date'       => 'date',
    ];

    public function enrollments()
    {
        return $this->hasMany(
            CadetProgramEnrollment::class,
            'cadet_program_id'
        );
    }
}
