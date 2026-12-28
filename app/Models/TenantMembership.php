<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TenantMembership extends Model{
 protected $fillable=['user_id','organization_type','organization_id','tenant_role_id','status'];
 public function role(){return $this->belongsTo(TenantRole::class,'tenant_role_id');}
 public function user(){return $this->belongsTo(User::class);}
}
