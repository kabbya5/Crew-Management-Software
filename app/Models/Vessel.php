<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vessel extends Model
{
    protected $fillable = [
        'shipowner_id',
        'name',
        'imo_number',
        'vessel_type',
        'flag',
        'status',
        'agency_id'
    ];

    public function shipowner(){return $this->belongsTo(Shipowner::class);}
    public function vacancies(){return $this->hasMany(Vacancy::class);}

    protected $casts = [
        'status' => 'boolean',
    ];
}
