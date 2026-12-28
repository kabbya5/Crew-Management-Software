<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $guarded = [];

    public function contract(){return $this->belongsTo(CrewContract::class,'contract_id');}
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function draft_user()
    {
        return $this->belongsTo(User::class, 'draft_by');
    }

    public function approve_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function authorize_user()
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    public function dispatch_user()
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function confirm_user()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function crew()
    {
        return $this->belongsTo(Crew::class);
    }

    public function application()
    {
        return $this->belongsTo(CrewApplication::class, 'application_id');
    }

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function vessel()
    {
        return $this->belongsTo(Vessel::class);
    }

    public function payments()
    {
        return $this->hasMany(SalaryPayment::class);
    }

    public function deductions()
    {
        return $this->hasMany(SalaryDeduction::class);
    }
}
