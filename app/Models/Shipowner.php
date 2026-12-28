<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipowner extends Model
{
    protected $fillable = [
        'representative_name',
        'name',
        'company',
        'country',
        'logo',
        'address',
        'phone',
        'email',
        'user_id',
        'status',
        'approval_status',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }

    public function vessels(){return $this->hasMany(Vessel::class);}
    public function vacancies(){return $this->hasMany(Vacancy::class);}

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
