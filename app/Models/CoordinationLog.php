<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoordinationLog extends Model
{
    protected $fillable = [
        'crew_id',
        'user_id',
        'from_office',
        'to_office',
        'channel',
        'coordinated_at',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'coordinated_at' => 'datetime',
        ];
    }

    public function crew(): BelongsTo
    {
        return $this->belongsTo(Crew::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
