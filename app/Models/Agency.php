<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    protected $fillable = [
        'approved_by',
        'approved_at',
        'rejection_reason',
        'name',
        'company',
        'type',
        'licence',
        'email',
        'phone',
        'country',
        'user_id',
        'status',
    ];
    public function user(){return $this->belongsTo(User::class);}
    public function crews(){return $this->hasMany(Crew::class);}
    public function vacancies(){return $this->hasMany(Vacancy::class);}
}
