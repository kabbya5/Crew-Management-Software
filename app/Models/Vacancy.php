<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = [
        'vacancy_code',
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
        'is_pinned'
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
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
