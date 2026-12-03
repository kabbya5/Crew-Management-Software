<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CadetAttendance extends Model
{
    protected $fillable = [
        'enrollment_id',
        'training_date',
        'subject',
        'hours',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'training_date' => 'date',
            'hours' => 'decimal:2',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(CadetProgramEnrollment::class, 'enrollment_id');
    }
}