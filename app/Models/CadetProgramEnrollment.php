<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'medical_status',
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

    public function getAttendancePresentHoursAttribute(): float
    {
        return $this->attendances()
            ->where('status', 'present')
            ->sum('hours');
    }

    public function getAttendanceScheduledHoursAttribute(): float
    {
        return $this->attendances()
            ->sum('hours');
    }

    public function getAttendancePercentageAttribute(): float
    {
        $scheduledHours = $this->attendance_scheduled_hours;

        if ($scheduledHours <= 0) {
            return 0.0;
        }

        return round(
            ($this->attendance_present_hours / $scheduledHours) * 100,
            2
        );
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

    public function attendances(): HasMany
    {
        return $this->hasMany(CadetAttendance::class, 'enrollment_id');
    }
}
