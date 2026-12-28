<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TenantRole extends Model {
 protected $fillable=['organization_type','organization_id','slug','name','is_system'];
 public function permissions(){return $this->hasMany(TenantRolePermission::class);}
}
