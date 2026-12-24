<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'status',
        'logo',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}

