<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Models\Vessel;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VesselController extends Controller
{
 private function tenant(Request $request):TenantContext{return $request->attributes->get('tenantContext');}
 public function index(Request $request){$t=$this->tenant($request);$t->authorize('vessels.view');
  $rows=$t->vessels()->when($request->filled('search'),fn($q)=>$q->where('name','like','%'.trim($request->search).'%'))
   ->orderByDesc('id')->paginate(15)->withQueryString();
  if($request->expectsJson())return response()->json([
   'data'=>$rows->getCollection()->map(fn($v)=>['id'=>$v->id,'name'=>$v->name,
     'imo'=>$v->imo_number,'vessel_type'=>$v->vessel_type,'flag'=>$v->flag,'status'=>$v->status]),
   'total'=>$rows->total(),'current_page'=>$rows->currentPage(),'last_page'=>$rows->lastPage(),
  ]);
  return view('tenants.vessels',['tenant'=>$t,'rows'=>$rows,'tenantRole'=>$t->type,'tenantName'=>$t->organization->company]);
 }
 public function store(Request $request){$t=$this->tenant($request);$t->authorize('vessels.manage');
  $data=$request->validate(['name'=>['required','string','max:180'],
   'imo_number'=>['nullable','digits:7','unique:vessels,imo_number'],
   'vessel_type'=>['required','string','max:180'],'flag'=>['nullable','string','max:120']]);
  $row=Vessel::create($data+['shipowner_id'=>$t->id,'status'=>true]);
  $t->audit('vessel.created','vessel',$row->id);return back()->with('success','Vessel created.');
 }
 public function update(Request $request,int $id){$t=$this->tenant($request);$t->authorize('vessels.manage');
  $row=$t->vessels()->findOrFail($id);
  $data=$request->validate(['name'=>['required','string','max:180'],
   'imo_number'=>['nullable','digits:7',Rule::unique('vessels','imo_number')->ignore($id)],
   'vessel_type'=>['required','string','max:180'],'flag'=>['nullable','string','max:120'], 'status'=>['nullable','boolean']]);
  $row->update($data);$t->audit('vessel.updated','vessel',$row->id);return back()->with('success','Vessel updated.');
 }
 public function destroy(Request $request,int $id){$t=$this->tenant($request);$t->authorize('vessels.manage');
  $row=$t->vessels()->findOrFail($id);
  abort_if($row->vacancies()->exists(),422,'This vessel has vacancy history; mark inactive instead.');
  $row->delete();$t->audit('vessel.deleted','vessel',$id);return back()->with('success','Vessel removed.');
 }
}
