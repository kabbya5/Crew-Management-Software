<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequiredRank extends Model
{
    protected $fillable = ['rank_id', 'document_required_id'];

    public function rank(){
        return $this->belongsTo(Rank::class);
    }
}
