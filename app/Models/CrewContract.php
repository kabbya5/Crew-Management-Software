<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrewContract extends Model
{
    protected $fillable = [
        'crew_id',
        'vacancy_id',
        'application_id',
        'vessel_id',
        'vessel_name',
        'shipowner_id',
        'agency_id',
        'sign_on',
        'planned_sign_off',
        'sign_off',
        'joining_port',
        'sign_off_port',
        'status',
        'reason',
        'currency',
        'monthly_salary',
        'signed_contract_file',
        'next_available',
        'settlement_status'
    ];
    protected function casts(): array
    {
        return ['sign_on' => 'date', 'planned_sign_off' => 'date', 'sign_off' => 'date', 'next_available' => 'date', 'monthly_salary' => 'decimal:2'];
    }
    public function crew()
    {
        return $this->belongsTo(Crew::class);
    }
    public function vessel()
    {
        return $this->belongsTo(Vessel::class);
    }
    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }
}
