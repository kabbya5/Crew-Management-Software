<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrewApplicationLog extends Model
{
    protected $fillable = [
        'application_id',
        'user_id',
        'previous_stage',
        'new_stage',
        'note',
    ];

    public function application()
    {
        return $this->belongsTo(
            CrewApplication::class,
            'application_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}