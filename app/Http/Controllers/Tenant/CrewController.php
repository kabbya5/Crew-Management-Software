<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Models\Crew;
use App\Models\CrewService;
use App\Models\CrewDocument;
use App\Models\CrewStcw;
use App\Models\Rank;
use App\Services\Tenancy\CrewIdentity;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Private Agency Crew. Tenant scope is always applied before finding a record. */
class CrewController extends Controller
{
 private function t(Request $r):TenantContext {return $r->attributes->get('tenantContext');}
 public function index(Request $r)
 {
  $t=$this->t($r);$t->authorize('crew.view');
  $rows=$t->crew()->with('rank')
   ->when($r->filled('search'),function($q)use($r){$s=trim($r->search);$q->where(fn($x)=>$x->where('crew_id','like','%'.$s.'%')->orWhere('full_name','like','%'.$s.'%')->orWhere('nationality','like','%'.$s.'%'));})
   ->when($r->filled('rank_id'),fn($q)=>$q->where('rank_id',$r->rank_id))
   ->orderByDesc('id')->paginate(20)->withQueryString();
  if($r->expectsJson())return response()->json([
   'data'=>$rows->getCollection()->map(fn($c)=>[
    'crew_id'=>$c->crew_id,'name'=>$c->full_name,'rank'=>$c->rank?->name,
    'nationality'=>$c->nationality,'status'=>$c->status,
    'edit_url'=>route('agency.crews.edit',$c->id)]),
   'total'=>$rows->total(),'current_page'=>$rows->currentPage(), 'last_page'=>$rows->lastPage(),
  ]);
  return view('tenants.crew.index',['tenant'=>$t,'tenantRole'=>$t->type,'tenantName'=>$t->organization->company,
   'rows'=>$rows,'ranks'=>Rank::orderBy('name')->get()]);
 }
 public function create(Request $r)
 {
  $t=$this->t($r);$t->authorize('crew.manage');
  return view('tenants.crew.form',['tenant'=>$t,'crew'=>new Crew(),'tenantRole'=>$t->type,
   'tenantName'=>$t->organization->company,'ranks'=>Rank::orderBy('name')->get()]);
 }
 public function edit(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('crew.manage');
  $crew=$t->crew()->with(['documents','stcws','services','nextOfKins','rank'])->findOrFail($id);
  return view('tenants.crew.form',['tenant'=>$t,'crew'=>$crew,'tenantRole'=>$t->type,
   'tenantName'=>$t->organization->company,'ranks'=>Rank::orderBy('name')->get()]);
 }
 public function store(Request $r)
 {
  $t=$this->t($r);$t->authorize('crew.manage');
  $data=$this->validated($r);
  $data['agency_id']=$t->id;
  $data['status']='available';
  $photo=$r->file('photo');
  unset($data['photo']);
  $crew=DB::transaction(fn()=>CrewIdentity::create($data));
  if($photo){$path=$photo->store('tenants/agency/'.$t->id.'/crew/'.$crew->id.'/photo','local');$crew->update(['photo'=>$path]);}
  $t->audit('crew.created','crew',$crew->id);
  return redirect()->route('agency.crews.edit',$crew->id)->with('success','Private agency crew created with permanent '.$crew->crew_id);
 }
 public function update(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('crew.manage');
  $crew=$t->crew()->findOrFail($id);
  $data=$this->validated($r);
  unset($data['photo']);
  $crew->update($data);
  if($r->hasFile('photo')){
   $path=$r->file('photo')->store('tenants/agency/'.$t->id.'/crew/'.$crew->id.'/photo','local');
   // Legacy public paths are not deleted automatically; privacy cleanup requires an approved migration.
   if($crew->photo && str_starts_with($crew->photo,'tenants/'))Storage::disk('local')->delete($crew->photo);
   $crew->update(['photo'=>$path]);
  }
  $t->audit('crew.updated','crew',$crew->id);return back()->with('success','Crew profile updated.');
 }
 private function validated(Request $r):array
 {
  return $r->validate([
   'full_name'=>['required','string','max:180'], 'rank_id'=>['required','integer','exists:ranks,id'],
   'nationality'=>['required','string','max:120'],'date_of_birth'=>['nullable','date','before:today'],
   'place_of_birth'=>['nullable','string','max:180'],'gender'=>['nullable','in:Male,Female,Other'],
   'mobile'=>['nullable','string','max:30'],'email'=>['nullable','email','max:180'],
   'current_location'=>['nullable','string','max:180'],'available_from'=>['nullable','date'],
   'height'=>['nullable','numeric','between:50,250'],'weight'=>['nullable','numeric','between:20,300'],
   'blood_group'=>['nullable','string','max:20'],'shoe_size'=>['nullable','string','max:50'],
   'shoe_size_standard'=>['nullable','in:EU,UK,US,CN,Other'],
   'boiler_suit_size'=>['nullable','string','max:30'],
   'english_proficiency'=>['nullable','string','max:60'],'chinese_proficiency'=>['nullable','string','max:60'],
   'remarks'=>['nullable','string','max:10000'],
   'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:5120'],
  ]);
 }
 public function addDocument(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('documents.manage');
  $crew=$t->crew()->findOrFail($id);
  $data=$r->validate([
   'document_type'=>['required','string','max:120'],'custom_name'=>['nullable','string','max:180'],
   'document_number'=>['nullable','string','max:180'],
   'issue_date'=>['nullable','date'],'expiry_date'=>['nullable','date','after_or_equal:issue_date'],
   'no_expiry'=>['nullable','boolean'],'file'=>['nullable','file','mimes:pdf,jpg,jpeg,png,webp','max:10240']]);
  if(($data['no_expiry']??false)&&isset($data['expiry_date']))return back()->withErrors(['expiry_date'=>'Select expiry date or No Expiry, not both.']);
  unset($data['file']);
  if($r->hasFile('file'))$data['file_path']=$r->file('file')->store('tenants/agency/'.$t->id.'/crew/'.$crew->id.'/documents','local');
  $doc=$crew->documents()->create($data);
  $t->audit('crew.document_added','crew_document',$doc->id);
  return back()->with('success','Document saved. Attachment is optional.');
 }
 public function addStcw(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('documents.manage');
  $crew=$t->crew()->findOrFail($id);
  $data=$r->validate(['course_name'=>['required','string','max:180'],'certificate_number'=>['nullable','string','max:180'],
   'issue_date'=>['nullable','date'],'expiry_date'=>['nullable','date','after_or_equal:issue_date'],
   'no_expiry'=>['nullable','boolean'],'file'=>['nullable','file','mimes:pdf,jpg,jpeg,png,webp','max:10240']]);
  unset($data['file']);
  if($r->hasFile('file'))$data['file_path']=$r->file('file')->store('tenants/agency/'.$t->id.'/crew/'.$crew->id.'/stcw','local');
  $cert=$crew->stcws()->create($data);
  $t->audit('crew.stcw_added','crew_stcw',$cert->id);
  return back()->with('success','STCW certificate saved.');
 }
 public function addSeaService(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('crew.manage');
  $crew=$t->crew()->findOrFail($id);
  $data=$r->validate([
   'rank'=>['required','string','max:120'],'vessel_name'=>['required','string','max:180'],
   'vessel_type'=>['nullable','string','max:180'],'dwt_bhp'=>['nullable','string','max:80'],
   'imo_number'=>['nullable','digits:7'],'vessel_flag'=>['nullable','string','max:120'],
   'main_engine'=>['nullable','string','max:180'],'sign_on'=>['required','date'],
   'sign_off'=>['required','date','after_or_equal:sign_on']]);
  $overlap=$crew->services()->where('sign_on','<=',$data['sign_off'])->where('sign_off','>=',$data['sign_on'])->exists();
  if($overlap)return back()->withErrors(['sign_on'=>'Sea service dates overlap an existing record.']);
  $service=$crew->services()->create($data);
  $t->audit('crew.sea_service_added','crew_service',$service->id);
  return back()->with('success','Sea service added; duration calculated from dates.');
 }
 public function downloadDocument(Request $r,int $crewId,int $docId)
 {
  $t=$this->t($r);$t->authorize('documents.view');
  $crew=$t->crew()->findOrFail($crewId);
  $doc=$crew->documents()->findOrFail($docId);
  $path=$doc->file_path;
  abort_unless($path && str_starts_with($path,'tenants/agency/'.$t->id.'/crew/'.$crew->id.'/documents/')
      && Storage::disk('local')->exists($path),404);
  $t->audit('crew.document_downloaded','crew_document',$doc->id);
  return Storage::disk('local')->download($path);
 }
 public function addNextOfKin(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('crew.manage');
  $crew=$t->crew()->findOrFail($id);
  $data=$r->validate([
   'full_name'=>['required','string','max:180'],'relationship'=>['nullable','string','max:80'],
   'mobile'=>['required','string','max:40'],'email'=>['nullable','email','max:180'],
   'address'=>['nullable','string','max:1000'],'priority'=>['required','in:primary,alternate']]);
  $item=$crew->nextOfKins()->create($data);
  $t->audit('crew.next_of_kin_added','crew_next_of_kin',$item->id);
  return back()->with('success','Emergency contact saved privately.');
 }
 public function printCv(Request $r,int $id)
 {
  $t=$this->t($r);$t->authorize('crew.view');
  $crew=$t->crew()->with(['rank','documents','services','stcws','nextOfKins'])->findOrFail($id);
  $internal=$r->query('format')==='internal';
  $t->audit('crew.cv_exported','crew',$crew->id,['internal'=>$internal]);
  return \Barryvdh\DomPDF\Facade\Pdf::loadView('tenants.crew.external-cv',[
    'crew'=>$crew,'organization'=>$t->organization->company,'internal'=>$internal
  ])->setPaper('a4')->download($crew->crew_id.'-CV.pdf');
 }
 public function downloadStcw(Request $r,int $crewId,int $stcwId)
 {
  $t=$this->t($r);$t->authorize('documents.view');
  $crew=$t->crew()->findOrFail($crewId);
  $item=$crew->stcws()->findOrFail($stcwId);$path=$item->file_path;
  abort_unless($path && str_starts_with($path,'tenants/agency/'.$t->id.'/crew/'.$crewId.'/stcw/')
    && Storage::disk('local')->exists($path),404);
  $t->audit('crew.stcw_downloaded','crew_stcw',$item->id);
  return Storage::disk('local')->download($path);
 }

}
