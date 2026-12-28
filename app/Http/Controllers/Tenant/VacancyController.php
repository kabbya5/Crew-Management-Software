<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\Rank;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VacancyController extends Controller
{
 private function tenant(Request $r):TenantContext{return $r->attributes->get('tenantContext');}
 public function index(Request $request){$t=$this->tenant($request);$t->authorize('vacancies.view');
  $rows=$t->vacancies()->with(['rank','vessel'])->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))
   ->when($request->filled('search'),fn($q)=>$q->where(function($x)use($request){$s=trim($request->search);$x->where('title','like','%'.$s.'%')->orWhere('client','like','%'.$s.'%');}))
   ->orderByDesc('id')->paginate(15)->withQueryString();
  if($request->expectsJson())return response()->json([
   'data'=>$rows->getCollection()->map(fn($v)=>[
     'code'=>$v->vacancy_code,'rank'=>$v->rank?->name,
     'vessel'=>$v->vessel?->name??$v->vessel,'status'=>$v->status,'slots'=>$v->slots]),
   'total'=>$rows->total(),'current_page'=>$rows->currentPage(),'last_page'=>$rows->lastPage(),
  ]);
  $ranks=Rank::orderBy('name')->get(['id','name']);
  $vessels=$t->type==='shipowner'?$t->vessels()->orderBy('name')->get():collect();
  return view('tenants.vacancies',['tenant'=>$t,'rows'=>$rows,'ranks'=>$ranks,'vessels'=>$vessels,'tenantRole'=>$t->type,'tenantName'=>$t->organization->company]);
 }
 public function store(Request $request){$t=$this->tenant($request);$t->authorize('vacancies.manage');
  $data=$this->validated($request,$t);
  if ($t->type === 'agency') $data['vessel_id'] = null;
  $vac=DB::transaction(function()use($data,$t){
   $fields=$data + ['vacancy_code'=>'VAC-'.strtoupper(Str::random(12)),
      'joined'=>0,'status'=>'Pending Approval',
      $t->type==='agency'?'agency_id':'shipowner_id'=>$t->id];
   if($t->type==='shipowner'){
    $vessel=$t->vessels()->findOrFail($data['vessel_id']);
    $fields['vessel']=$vessel->name;$fields['imo']=$vessel->imo_number;
    $fields['type']=$vessel->vessel_type;
   }
   return Vacancy::create($fields);
  });
  $t->audit('vacancy.created','vacancy',$vac->id);
  return back()->with('success','Vacancy submitted for central publication approval.');
 }
 public function update(Request $request,int $id){$t=$this->tenant($request);$t->authorize('vacancies.manage');
  $vac=$t->vacancies()->findOrFail($id);
  abort_if(in_array(strtolower($vac->status),['filled','cancelled'],true),422,'Closed vacancy is locked.');
  $data=$this->validated($request,$t);
  if ($t->type === 'agency') $data['vessel_id'] = null;
  if($t->type==='shipowner'){
    $vessel=$t->vessels()->findOrFail($data['vessel_id']);
    $data['vessel']=$vessel->name;$data['imo']=$vessel->imo_number;$data['type']=$vessel->vessel_type;
  }
  $vac->update($data+['status'=>'Pending Approval']);
  $t->audit('vacancy.updated_requires_review','vacancy',$vac->id);
  return back()->with('success','Vacancy updated; republishing requires approval.');
 }
 public function close(Request $request,int $id){$t=$this->tenant($request);$t->authorize('vacancies.manage');
  $vac=$t->vacancies()->findOrFail($id);$vac->update(['status'=>'Closed']);
  $t->audit('vacancy.closed','vacancy',$id);return back()->with('success','Vacancy closed.');
 }
 private function validated(Request $request,TenantContext $t):array
 {
  return $request->validate([
   'title'=>['required','string','max:180'], 'client'=>['required','string','max:180'],
   'rank_id'=>['required','integer','exists:ranks,id'],
   'vessel_id'=>$t->type==='shipowner'?['required','integer']:['prohibited'],
   'vessel'=>$t->type==='agency'?['required','string','max:180']:['nullable','string','max:180'],
   'imo'=>['nullable','digits:7'],
   'type'=>$t->type==='agency'?['required','string','max:180']:['nullable','string','max:180'],
   'nationality'=>['nullable','string','max:180'], 'min_months'=>['nullable','numeric','min:0'],
   'salary'=>['nullable','numeric','min:0'], 'slots'=>['required','integer','between:1,500'],
   'joining'=>['nullable','date'], 'deadline'=>['nullable','date'],
   'contract_months'=>['nullable','integer','between:1,36'],'port'=>['nullable','string','max:180'],
   'notes'=>['nullable','string','max:10000']
  ]);
 }
}
