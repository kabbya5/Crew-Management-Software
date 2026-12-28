<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Models\TenantRole;
use App\Models\TenantMembership;
use App\Models\User;
use App\Services\Tenancy\PermissionCatalog;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
 private function t(Request $r):TenantContext{return $r->attributes->get('tenantContext');}
 public function index(Request $r)
 {
  $t=$this->t($r);$t->authorize('users.view');
  $roles=TenantRole::where('organization_type',$t->type)->where('organization_id',$t->id)->with('permissions')->orderBy('name')->get();
  $members=TenantMembership::where('organization_type',$t->type)->where('organization_id',$t->id)
     ->with(['user','role'])->paginate(20);
  return view('tenants.team',['tenant'=>$t,'members'=>$members,'roles'=>$roles,
   'tenantRole'=>$t->type,'tenantName'=>$t->organization->company,
   'allPermissions'=>PermissionCatalog::ALL]);
 }
 public function addMember(Request $r)
 {
  $t=$this->t($r);$t->authorize('users.manage');
  $d=$r->validate(['email'=>['required','email','exists:users,email'], 'tenant_role_id'=>['required','integer']]);
  $role=TenantRole::where('organization_type',$t->type)->where('organization_id',$t->id)->findOrFail($d['tenant_role_id']);
  $user=User::where('email',$d['email'])->firstOrFail();
  abort_if($user->id===$t->organization->user_id,422,'Owner access cannot be changed here.');
  // Identity from email, not a posted tenant ID. Existing user explicitly accepts membership via account administrator.
  $m=TenantMembership::updateOrCreate([
   'user_id'=>$user->id,'organization_type'=>$t->type,'organization_id'=>$t->id],
   ['tenant_role_id'=>$role->id,'status'=>'pending']);
  $t->audit('team.member_assigned','tenant_membership',$m->id);
  return back()->with('success','Membership invitation recorded. The employee must accept from their own account.');
 }
 public function removeMember(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('users.manage');
  $member=TenantMembership::where('organization_type',$t->type)->where('organization_id',$t->id)->findOrFail($id);
  $member->update(['status'=>'revoked']);
  $t->audit('team.membership_revoked','tenant_membership',$member->id);
  return back()->with('success','Employee access revoked.');
 }
 public function storeRole(Request $r)
 {
  $t=$this->t($r);$t->authorize('roles.manage');
  $d=$r->validate(['name'=>['required','string','max:100'], 'slug'=>['required','alpha_dash','max:70'],
   'permissions'=>['nullable','array'],'permissions.*'=>[Rule::in(PermissionCatalog::ALL)]]);
  abort_if(TenantRole::where('organization_type',$t->type)->where('organization_id',$t->id)->where('slug',$d['slug'])->exists(),422,'Role already exists for this organization.');
  $role=DB::transaction(function()use($t,$d){
   $role=TenantRole::create(['organization_type'=>$t->type,'organization_id'=>$t->id,'slug'=>$d['slug'],'name'=>$d['name'],'is_system'=>false]);
   foreach(array_unique($d['permissions']??[]) as $permission)$role->permissions()->create(['permission'=>$permission]);
   return $role;
  });
  $t->audit('role.created','tenant_role',$role->id);
  return back()->with('success','Custom company role created.');
 }
 public function updateRole(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('roles.manage');
  $role=TenantRole::where('organization_type',$t->type)->where('organization_id',$t->id)->findOrFail($id);
  $d=$r->validate(['name'=>['required','string','max:100'], 'permissions'=>['nullable','array'],
    'permissions.*'=>[Rule::in(PermissionCatalog::ALL)]]);
  DB::transaction(function()use($role,$d){$role->update(['name'=>$d['name']]);
   $role->permissions()->delete();foreach(array_unique($d['permissions']??[]) as $permission)$role->permissions()->create(['permission'=>$permission]);});
  $t->audit('role.permissions_updated','tenant_role',$role->id);
  return back()->with('success','Role permissions saved.');
 }
 public function invitations(Request $r)
 {
  $rows=TenantMembership::where('user_id',$r->user()->id)->where('status','pending')
      ->with('role')->orderByDesc('id')->get();
  return view('tenants.invitations',['rows'=>$rows]);
 }
 public function accept(Request $r,int $id)
 {
  $row=TenantMembership::where('user_id',$r->user()->id)->where('status','pending')->findOrFail($id);
  abort_unless(in_array($row->organization_type,['agency','shipowner'],true),403);
  $org=($row->organization_type==='agency'?\App\Models\Agency::class:\App\Models\Shipowner::class)::findOrFail($row->organization_id);
  $row->update(['status'=>'active']);
  return redirect()->route($row->organization_type.'.dashboard')->with('success','Membership accepted.');
 }

}
