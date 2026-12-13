<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrewCorrectionItem extends Model
{
    public function crew()
    {
        return $this->belongsTo(Crew::class);
    }
}
