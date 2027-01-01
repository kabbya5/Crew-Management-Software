<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Vacancy extends Model
{
    protected $fillable = [
        'vacancy_code',
        'title',
        'vessel',
        'imo',
        'type',
        'nationality',
        'shipowner_id',
        'agency_id',
        'deadline',
        'client',
        'vessel_id',
        'rank_id',
        'min_months',
        'salary',
        'slots',
        'joined',
        'joining',
        'contract_months',
        'port',
        'status',
        'notes',
        'is_pinned',
        'basic_salary',
        'allowance',
        'leave_pay',
        'overtime',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'joining' => 'date',
            'min_months' => 'decimal:2',
            'salary' => 'decimal:2',
        ];
    }

    public function getRemainingSlotsAttribute(): int
    {
        return max(0, $this->slots - $this->joined);
    }

    public function getIsFilledAttribute(): bool
    {
        return $this->remaining_slots === 0;
    }

    public function shipowner(){return $this->belongsTo(Shipowner::class);}
    public function agency(){return $this->belongsTo(Agency::class);}
    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }

    public function vessel(){
        return $this->belongsTo(Vessel::class);
    }

    public function applications()
    {
        return $this->hasMany(CrewApplication::class);
    }
}
