<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CadetProgramEnrollment extends Model
{
    protected $fillable = [
        'cadet_program_id',
        'crew_id',
        'cadet_type',
        'package_amount',
        'status',
        'enrolled_at',

        'arrival_date',
        'visa_status',
        'admission_status',
        'accommodation_status',
        'food_status',
        'training_status',
        'interview_status',
        'joining_note',
        'paid_amount',
        'policy_accepted',
        'exception_status',
        'extension_date',
        'refund_amount',
        'exception_note',
    ];

    protected function casts(): array
    {
        return [
            'package_amount' => 'decimal:2',
            'enrolled_at' => 'datetime',
            'arrival_date' => 'date',
            'extension_date' => 'date',
            'policy_accepted' => 'boolean',
            'paid_amount' => 'decimal:2',
            'refund_amount' => 'decimal:2',
        ];
    }

    public function cadet()
    {
        return $this->belongsTo(
            CadetProgram::class,
            'cadet_program_id'
        );
    }

    public function crew()
    {
        return $this->belongsTo(Crew::class);
    }
}