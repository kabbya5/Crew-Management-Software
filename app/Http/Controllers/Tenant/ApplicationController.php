<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Models\Crew;
use App\Models\CrewApplication;
use App\Models\CrewContract;
use App\Models\Vacancy;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
 private function t(Request $r):TenantContext{return $r->attributes->get('tenantContext');}
 public function downloadContract(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('contracts.view');
  $contract=CrewContract::where($t->type==='agency'?'agency_id':'shipowner_id',$t->id)->findOrFail($id);
  $path=$contract->signed_contract_file;
  abort_unless($path && str_starts_with($path,'contracts/'.$contract->id.'/')
   && \Illuminate\Support\Facades\Storage::disk('local')->exists($path),404);
  $t->audit('contract.document_downloaded','crew_contract',$contract->id);
  return \Illuminate\Support\Facades\Storage::disk('local')->download($path);
 }

 public function index(Request $r)
 {
  $t=$this->t($r);$t->authorize('applications.view');
  $rows=$t->applications()->with(['crew.rank','vacancy.rank','vacancy.vessel'])
   ->when($r->filled('stage'),fn($q)=>$q->where('status',$r->stage))
   ->orderByDesc('id')->paginate(20)->withQueryString();
  if($r->expectsJson())return response()->json([
   'data'=>$rows->getCollection()->map(fn($app)=>[
     'id'=>$app->id,'crew'=>$app->crew?->full_name,'vacancy'=>$app->vacancy?->vacancy_code,
     'status'=>$app->status,'interview_date'=>$app->interview_date,'follow_up_date'=>$app->follow_up_date]),
   'total'=>$rows->total(),'current_page'=>$rows->currentPage(),'last_page'=>$rows->lastPage(),
  ]);
  return view('tenants.applications',['tenant'=>$t,'rows'=>$rows,
   'tenantRole'=>$t->type,'tenantName'=>$t->organization->company,
   'crews'=>$t->type==='agency'?$t->crew()->with('rank')->orderBy('full_name')->get():collect(),
   'vacancies'=>$t->type==='agency'?Vacancy::publicOpen()->get():$t->vacancies()->get()]);
 }
 public function store(Request $r)
 {
  $t=$this->t($r);$t->authorize('applications.manage');
  abort_unless($t->type==='agency',403);
  $data=$r->validate(['crew_id'=>['required','integer'],'vacancy_id'=>['required','integer']]);
  $crew=$t->crew()->findOrFail($data['crew_id']);
  $vac=Vacancy::publicOpen()->findOrFail($data['vacancy_id']);
  if ($vac->rank_id && $crew->rank_id && $vac->rank_id !== $crew->rank_id)
   return back()->withErrors(['crew_id'=>'Candidate rank does not match this vacancy.']);
  $exists=CrewApplication::where('crew_id',$crew->id)->where('vacancy_id',$vac->id)
     ->whereNotIn('status',['rejected','withdrawn'])->exists();
  if($exists)return back()->withErrors(['crew_id'=>'There is already an active application for this vacancy.']);
  $application=CrewApplication::create(['crew_id'=>$crew->id,'vacancy_id'=>$vac->id,'status'=>'applied',
    'next_action'=>'Principal screening']);
  $t->audit('application.created','crew_application',$application->id);
  return back()->with('success','Application submitted for review.');
 }
 public function update(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('applications.manage');
  $app=$t->applications()->findOrFail($id);
  $data=$r->validate([
   'status'=>['required','in:applied,shortlisted,interview_scheduled,interview_passed,interview_failed,selected,ready_to_join,joined,rejected,on_hold,withdrawn'],
   'interview_result'=>['nullable','in:Pending,Scheduled,Passed,Failed'],
   'interview_date'=>['nullable','date'],'principal_approval'=>['nullable','in:Pending,Approved,Rejected'],
   'visa_status'=>['nullable','in:Pending,Approved,Not required,Processing'],
   'travel_status'=>['nullable','in:Pending,Confirmed,Not required'],
   'contract_signed'=>['nullable','boolean'],'salary'=>['nullable','numeric','min:0'],
   'expected_joining'=>['nullable','date'],'next_action'=>['nullable','string','max:180'],
   'follow_up_date'=>['nullable','date'],'notes'=>['nullable','string','max:4000']]);
  abort_if($data['status']==='joined',422,'Joining must use actual Sign On action.');
  if($data['status']==='ready_to_join'){
   $merged=$app->toArray()+$data;
   if(($data['interview_result']??$app->interview_result)!=='Passed'
     || ($data['principal_approval']??$app->principal_approval)!=='Approved'
     || !($data['contract_signed']??$app->contract_signed)
     || !($data['expected_joining']??$app->expected_joining))
      return back()->withErrors(['status'=>'Passed interview, principal approval, signed contract, and joining date required.']);
  }
  $app->update($data);
  $t->audit('application.updated','crew_application',$app->id,['stage'=>$data['status']]);
  return back()->with('success','Application updated.');
 }
 public function contracts(Request $r)
 {
  $t=$this->t($r);$t->authorize('contracts.view');
  $rows=CrewContract::with(['crew.rank','vessel'])->where($t->type==='agency'?'agency_id':'shipowner_id',$t->id)
    ->when($r->filled('status'),fn($q)=>$q->where('status',$r->status))->orderByDesc('id')->paginate(20);
  return view('tenants.contracts',['tenant'=>$t,'rows'=>$rows,'tenantRole'=>$t->type,'tenantName'=>$t->organization->company,
    'apps'=>$t->applications()->where('status','ready_to_join')->with(['crew','vacancy.vessel'])->get()]);
 }
 public function signOn(Request $r)
 {
  $t=$this->t($r);$t->authorize('contracts.manage');
  $data=$r->validate(['application_id'=>['required','integer'],
   'sign_on'=>['required','date','before_or_equal:today'],
   'planned_sign_off'=>['required','date','after:sign_on'],
   'joining_port'=>['nullable','string','max:120'],
   'monthly_salary'=>['required','numeric','min:1'],'currency'=>['required','in:USD,BDT,CNY,AED,EUR'],
   'signed_contract'=>['required','file','mimes:pdf','max:10240']]);
  $app=$t->applications()->with(['crew','vacancy.vessel'])->findOrFail($data['application_id']);
  $vac=$app->vacancy;
  abort_unless($vac && ($vac->vessel_id || $vac->vessel),422,'Vessel details are required.');
  if($t->type==='agency')abort_unless((int)$app->crew->agency_id===$t->id,403);
  $contract=DB::transaction(function()use($app,$vac,$data,$t){
   $locked=Vacancy::whereKey($vac->id)->lockForUpdate()->firstOrFail();
   $current=CrewApplication::whereKey($app->id)->lockForUpdate()->firstOrFail();
   abort_unless($current->status==='ready_to_join',422,'Application must be ready to join.');
   abort_if($locked->joined >= $locked->slots,422,'No vacancy positions remain.');
   abort_if(CrewContract::where('crew_id',$app->crew_id)->where('status','onboard')->exists(),422,'Crew already has an active contract.');
   $record=CrewContract::create([
    'crew_id'=>$app->crew_id,'application_id'=>$app->id,'vacancy_id'=>$vac->id,'vessel_id'=>$vac->vessel_id,
    'vessel_name'=>$vac->vessel?->name ?: $vac->vessel,
    'shipowner_id'=>$vac->shipowner_id,'agency_id'=>$app->crew->agency_id,
    'sign_on'=>$data['sign_on'],'planned_sign_off'=>$data['planned_sign_off'],
    'joining_port'=>$data['joining_port']??null,'currency'=>$data['currency'],
    'monthly_salary'=>$data['monthly_salary'],'status'=>'onboard',
   ]);
   $current->update(['status'=>'joined']);
   $locked->increment('joined');
   $app->crew->update(['status'=>'onboarded']);
   CrewApplication::where('crew_id',$app->crew_id)->where('id','!=',$app->id)
      ->whereNotIn('status',['joined','rejected','withdrawn'])->update(['status'=>'withdrawn']);
   return $record;
  });
  // Uploaded contract becomes private; saving it after transaction avoids storage inside DB commit.
  $path=$r->file('signed_contract')->store('contracts/'.$contract->id.'/signed','local');
  $contract->update(['signed_contract_file'=>$path]);
  $t->audit('contract.signed_on','crew_contract',$contract->id);
  return back()->with('success','Sign On recorded; crew is now Onboard.');
 }
 public function signOff(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('contracts.manage');
  $contract=CrewContract::where($t->type==='agency'?'agency_id':'shipowner_id',$t->id)->findOrFail($id);
  $data=$r->validate(['sign_off'=>['required','date','before_or_equal:today'],
   'sign_off_port'=>['nullable','string','max:120'],
   'reason'=>['required','string','max:120'],
   'next_available'=>['required','date','after_or_equal:sign_off'],
   'settlement_status'=>['required','in:pending,under_review,completed']]);
  abort_if($contract->status!=='onboard' || $data['sign_off']<$contract->sign_on->format('Y-m-d'),422,'Invalid sign-off date/status.');
  DB::transaction(function()use($contract,$data){
   $contract->update($data+['status'=>'signed_off']);
   $contract->crew->update(['status'=>'home','available_from'=>$data['next_available']]);
   $contract->crew->services()->firstOrCreate(
    ['vessel_name'=>$contract->vessel_name,'sign_on'=>$contract->sign_on->format('Y-m-d')],
    ['rank'=>$contract->crew->rank?->name??'Crew','vessel_type'=>$contract->vessel?->vessel_type,
     'imo_number'=>$contract->vessel?->imo_number,'sign_off'=>$data['sign_off']]);
  });
  $t->audit('contract.signed_off','crew_contract',$contract->id);
  return back()->with('success','Sign Off recorded; crew returned to rejoining pool.');
 }
}
