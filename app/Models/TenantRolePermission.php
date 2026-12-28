<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TenantRolePermission extends Model{
 public $timestamps=false;
 protected $fillable=['tenant_role_id','permission'];
}
