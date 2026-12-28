<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Models\Crew;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

/** Shipowner does NOT get global crew search; list only individually approved grants. */
class GrantedCrewController extends Controller
{
 private function t(Request $r):TenantContext{return $r->attributes->get('tenantContext');}
 public function index(Request $r)
 {
  $t=$this->t($r);$t->requireApproved();abort_unless($t->type==='shipowner',403);
  $ids=$t->grantedCrewIds();
  $rows=Crew::whereIn('id',$ids)->with('rank')->orderBy('full_name')->paginate(20);
  return view('tenants.granted-crews',['tenant'=>$t,'tenantRole'=>$t->type,
    'tenantName'=>$t->organization->company,'rows'=>$rows]);
 }
 public function show(Request $r,int $id)
 {
  $t=$this->t($r);$t->requireApproved();abort_unless($t->type==='shipowner',403);
  $crew=Crew::with(['rank','services'])->findOrFail($id);
  abort_unless($t->canViewCrew($crew),403);
  $t->audit('shipowner.crew_profile_viewed','crew',$crew->id);
  return view('tenants.granted-crew',['tenant'=>$t,'tenantRole'=>$t->type,
   'tenantName'=>$t->organization->company,'crew'=>$crew]);
 }
 public function download(Request $r,int $id)
 {
  $t=$this->t($r);$t->requireApproved();abort_unless($t->type==='shipowner',403);
  $crew=Crew::with(['rank','services'])->findOrFail($id);
  abort_unless($t->canViewCrew($crew,true),403);
  $t->audit('shipowner.crew_cv_exported','crew',$crew->id);
  return Pdf::loadView('tenants.crew.external-cv',['crew'=>$crew])
     ->setPaper('a4')->download('Mariner-CV-'.$crew->crew_id.'.pdf');
 }
}
