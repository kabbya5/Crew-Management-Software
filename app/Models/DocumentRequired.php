<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequired extends Model
{
    protected $fillable = ['profile_code', 'profile_name'];

    public function documentRanks()
    {
        return $this->hasMany(DocumentRequiredRank::class);
    }

    public function documentTypes()
    {
        return $this->hasMany(DocumentRequiredType::class, 'document_required_id');
    }
}
