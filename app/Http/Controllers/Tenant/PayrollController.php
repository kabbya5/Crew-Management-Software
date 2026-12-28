<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Exports\TenantSalaryExport;
use App\Models\CrewContract;
use App\Models\Salary;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

/** Tenant payroll; calculations retain legacy Salary fields, no external bank transaction. */
class PayrollController extends Controller
{
 private function t(Request $r):TenantContext{return $r->attributes->get('tenantContext');}
 private function scoped(Request $r){$t=$this->t($r);$t->authorize('payroll.view');return $t;}
 public function index(Request $r)
 {
  $t=$this->scoped($r);
  $month=(int)$r->input('month',now()->month);$year=(int)$r->input('year',now()->year);
  abort_unless($month>=1&&$month<=12&&$year>=2000&&$year<=2100,422);
  $q=$t->payroll()->with(['crew','vessel','vacancy'])->where('month',$month)->where('year',$year)
    ->when($r->filled('vessel_id'),fn($q)=>$q->where('vessel_id',$r->vessel_id));
  $summary=(clone $q)->selectRaw('currency, COUNT(*) as records, SUM(net_salary) as net, SUM(paid_amount) as paid')
       ->groupBy('currency')->get();
  $vesselSummary=(clone $q)->get()->groupBy(fn($x)=>$x->vessel?->name ?? $x->vacancy?->vessel ?? 'Unassigned')
      ->map(fn($g)=>['count'=>$g->count(),'net'=>$g->sum('net_salary'),'paid'=>$g->sum('paid_amount'),'currency'=>$g->first()->currency]);
  $rows=$q->orderByDesc('id')->paginate(20)->withQueryString();
  if($r->expectsJson())return response()->json([
   'data'=>$rows->getCollection()->map(fn($row)=>['id'=>$row->id,
     'crew'=>$row->crew?->full_name,'vessel'=>$row->vessel?->name??$row->vacancy?->vessel,
     'currency'=>$row->currency,'net'=>$row->net_salary,'paid'=>$row->paid_amount,'status'=>$row->status]),
   'total'=>$rows->total(),'current_page'=>$rows->currentPage(),'last_page'=>$rows->lastPage(),
   'summary'=>$summary,
  ]);
  $contracts=CrewContract::with(['crew','vessel'])
     ->where($t->type==='agency'?'agency_id':'shipowner_id',$t->id)->where('status','onboard')->get();
  return view('tenants.payroll.index',compact('t','rows','contracts','summary','vesselSummary','month','year')+
   ['tenant'=>$t,'tenantRole'=>$t->type,'tenantName'=>$t->organization->company]);
 }
 public function create(Request $r)
 {
  $t=$this->t($r);$t->authorize('payroll.create');
  $d=$r->validate(['contract_id'=>['required','integer'],'month'=>['required','integer','between:1,12'],
    'year'=>['required','integer','between:2000,2100']]);
  $contract=CrewContract::where($t->type==='agency'?'agency_id':'shipowner_id',$t->id)
     ->where('status','onboard')->findOrFail($d['contract_id']);
  $first=Carbon::create($d['year'],$d['month'],1);$last=$first->copy()->endOfMonth();
  abort_if($contract->sign_on->gt($last) || ($contract->sign_off && $contract->sign_off->lt($first)),422,'Contract not active during this payroll period.');
  $days=$last->day;
  $from=$contract->sign_on->gt($first)?$contract->sign_on:$first;
  $to=$contract->sign_off&&$contract->sign_off->lt($last)?$contract->sign_off:$last;
  $payable=$from->diffInDays($to)+1;
  $basic=round((float)$contract->monthly_salary*$payable/$days,2);
  $salary=DB::transaction(function()use($contract,$d,$basic,$t){
   $duplicate=Salary::where('crew_id',$contract->crew_id)->where('month',$d['month'])->where('year',$d['year'])->exists();
   abort_if($duplicate,422,'A payroll row for this crew and month already exists.');
   return Salary::create(['user_id'=>$contract->crew?->user_id,'crew_id'=>$contract->crew_id,
     'application_id'=>$contract->application_id,'vacancy_id'=>$contract->vacancy_id,
     'vessel_id'=>$contract->vessel_id,'contract_id'=>$contract->id,'month'=>$d['month'],'year'=>$d['year'],
     'contract_salary'=>(float)$contract->monthly_salary*max(1,$contract->sign_on->diffInMonths($contract->planned_sign_off)),
     'contract_months'=>max(1,$contract->sign_on->diffInMonths($contract->planned_sign_off)),
     'basic_salary'=>$basic,'gross_salary'=>$basic,'net_salary'=>$basic,
     'currency'=>$contract->currency,'status'=>'draft','paid_amount'=>0,
     'draft_by'=>$t->user->id,'draft_at'=>now()]);
  });
  $t->audit('payroll.draft_created','salary',$salary->id);
  return back()->with('success','Monthly payroll draft created.');
 }
 public function update(Request $r,int $id)
 {
  $t=$this->t($r);$t->requireApproved();
  $data=$r->validate(['action'=>['required','in:update,approve,authorize,dispatch,confirm'],
    'allowance'=>['nullable','numeric','min:0'],'overtime'=>['nullable','numeric','min:0'],
    'bonus'=>['nullable','numeric','min:0'],'deduction'=>['nullable','numeric','min:0'],
    'advance_deduction'=>['nullable','numeric','min:0'],
    'paid_amount'=>['nullable','numeric','min:0'],
    'dispatch_reference'=>['nullable','string','max:180'],
    'payment_reference'=>['nullable','string','max:180'],
    'notes'=>['nullable','string','max:5000']]);
  $needed=match($data['action']){'update'=>'payroll.create','approve'=>'payroll.approve','authorize'=>'payroll.approve',
      'dispatch'=>'payroll.dispatch','confirm'=>'payroll.confirm'};
  abort_unless($t->permits($needed),403);
  DB::transaction(function()use($t,$data,$id){
   $row=$t->payroll()->whereKey($id)->lockForUpdate()->firstOrFail();
   $action=$data['action'];
   if($action==='update'){
    abort_unless($row->status==='draft',422,'Approved or dispatched amounts are locked.');
    $numbers=['allowance','overtime','bonus','deduction','advance_deduction'];
    foreach($numbers as $n)if(array_key_exists($n,$data))$row->{$n}=$data[$n];
    $row->gross_salary=round((float)$row->basic_salary+(float)$row->allowance+(float)$row->overtime+(float)$row->bonus,2);
    $row->net_salary=round((float)$row->gross_salary-(float)$row->deduction-(float)$row->advance_deduction,2);
    abort_if($row->net_salary<0,422,'Net salary cannot be negative.');
   }else{
    $transitions=['approve'=>['draft','approved'],'authorize'=>['approved','authorized'],
      'dispatch'=>['authorized','dispatched'],'confirm'=>['dispatched','confirmed']];
    [$from,$to]=$transitions[$action];
    abort_unless($row->status===$from,422,'Invalid salary workflow state.');
    // Separate duty: maker must not approve own salary, dispatcher must not confirm their dispatch.
    if(in_array($action,['approve','authorize'],true))
       abort_if((int)$row->draft_by===$t->user->id,403,'Maker cannot approve their own payroll.');
    if($action==='confirm')abort_if((int)$row->dispatched_by===$t->user->id,403,'Dispatcher cannot confirm own payment.');
    if($action==='dispatch'){
      abort_unless(!empty($data['dispatch_reference']),422,'Dispatch reference required.');
      $row->dispatch_reference=$data['dispatch_reference'];
    }
    if($action==='confirm'){
      abort_unless(!empty($data['payment_reference']),422,'Independent payment confirmation required.');
      abort_unless(isset($data['paid_amount'])&&$data['paid_amount']<=$row->net_salary,422,'Confirmed paid amount invalid.');
      $row->payment_reference=$data['payment_reference'];$row->paid_amount=$data['paid_amount'];
    }
    $row->status=$to;
    $field=['approve'=>'approved','authorize'=>'authorized','dispatch'=>'dispatched','confirm'=>'confirmed'][$action];
    $by=$field.'_by';$at=$field.'_at';$row->{$by}=$t->user->id;$row->{$at}=now();
   }
   if(isset($data['notes']))$row->notes=$data['notes'];
   $row->save();$t->audit('payroll.'.$action,'salary',$row->id);
  });
  return back()->with('success','Payroll workflow updated.');
 }
 public function payslip(Request $r,int $id)
 {
  $t=$this->scoped($r);$row=$t->payroll()->with(['crew','vessel','vacancy'])->findOrFail($id);
  $t->audit('payroll.payslip_downloaded','salary',$row->id);
  return Pdf::loadView('tenants.payroll.payslip',['row'=>$row,'organization'=>$t->organization->company])
    ->setPaper('a4')->download('Payslip-'.$row->id.'.pdf');
 }
 public function export(Request $r)
 {
  $t=$this->scoped($r);abort_unless($t->permits('reports.export')||$t->owner,403);
  $data=$r->validate(['month'=>['required','integer','between:1,12'],'year'=>['required','integer','between:2000,2100'],
    'vessel_id'=>['nullable','integer'],'format'=>['required','in:xlsx,pdf']]);
  $rows=$t->payroll()->with(['crew','vessel','vacancy'])
     ->where('month',$data['month'])->where('year',$data['year'])
     ->when(isset($data['vessel_id']),fn($q)=>$q->where('vessel_id',$data['vessel_id']))->get();
  $t->audit('payroll.exported','payroll_export',$t->id,['period'=>$data['year'].'-'.$data['month'],'count'=>$rows->count()]);
  if($data['format']==='xlsx')return Excel::download(new TenantSalaryExport($rows),'Payroll-'.$data['year'].'-'.$data['month'].'.xlsx');
  return Pdf::loadView('tenants.payroll.sheet',['rows'=>$rows,'organization'=>$t->organization->company,
    'month'=>$data['month'],'year'=>$data['year']])->setPaper('a4','landscape')->download('Payroll-Sheet.pdf');
 }
}
