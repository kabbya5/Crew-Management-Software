<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequiredType extends Model
{
    protected $fillable = ['document_type','document_name','document_required_id'];
}
