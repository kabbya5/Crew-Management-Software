<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    protected $fillable = [
        'name',
        'company',
        'licence',
        'email',
        'phone',
        'country',
        'user_id',
        'status',
    ];
}