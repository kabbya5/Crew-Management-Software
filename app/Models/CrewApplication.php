<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrewApplication extends Model
{
    protected $fillable = [
        'crew_id',
        'vacancy_id',
        'interview_result',
        'interview_date',
        'principal_approval',
        'visa_status',
        'travel_status',
        'contract_signed',
        'salary',
        'expected_joining',
        'next_action',
        'follow_up_date',
        'responsible_staff',
        'notes',
        'status',
        'basic_salary',
        'allowance',
        'leave_pay',
        'overtime',
    ];

    protected function casts(): array
    {
        return [
            'interview_date' => 'date',
            'expected_joining' => 'date',
            'follow_up_date' => 'date',
            'contract_signed' => 'boolean',
            'salary' => 'decimal:2',
        ];
    }

    public function crew()
    {
        return $this->belongsTo(Crew::class);
    }

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function logs()
    {
        return $this->hasMany(CrewApplicationLog::class, 'application_id')
            ->latest();
    }

    public function salary()
    {
        return $this->hasOne(Salary::class, 'application_id');
    }
}
