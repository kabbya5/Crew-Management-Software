<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\Crew;
use App\Models\CrewDocument;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;

class ReportController extends Controller
{
 private function t(Request $r):TenantContext{return $r->attributes->get('tenantContext');}
 public function index(Request $r)
 {
  $t=$this->t($r);$t->authorize('reports.view');
  $monthly=$t->payroll()->selectRaw('year,month,currency,SUM(net_salary) as net,SUM(paid_amount) as paid')
      ->groupBy('year','month','currency')->orderByDesc('year')->orderByDesc('month')->limit(24)->get();
  $status=$t->applications()->selectRaw('status,COUNT(*) as total')->groupBy('status')->get();
  $expiringDocs=$t->type==='agency' ? \App\Models\CrewDocument::with('crew:id,crew_id,full_name,agency_id')
      ->whereIn('crew_id',$t->crew()->select('id'))->where('no_expiry',false)
      ->whereNotNull('expiry_date')->whereDate('expiry_date','<=',now()->addDays(90))
      ->orderBy('expiry_date')->limit(50)->get() : collect();
  $expiringStcw=$t->type==='agency' ? \App\Models\CrewStcw::with('crew:id,crew_id,full_name,agency_id')
      ->whereIn('crew_id',$t->crew()->select('id'))->where('no_expiry',false)
      ->whereNotNull('expiry_date')->whereDate('expiry_date','<=',now()->addDays(90))
      ->orderBy('expiry_date')->limit(50)->get() : collect();
  return view('tenants.reports',['tenant'=>$t,'tenantRole'=>$t->type,'tenantName'=>$t->organization->company,
   'monthly'=>$monthly,'statuses'=>$status,'expiringDocs'=>$expiringDocs,'expiringStcw'=>$expiringStcw]);
 }
 public function export(Request $r)
 {
  $t=$this->t($r);$t->authorize('reports.export');
  $type=$r->validate(['type'=>['required','in:crew,vacancies,applications']])['type'];
  if($type==='crew') abort_unless($t->type==='agency',403);
  $filename='Maritime-'.$t->type.'-'.$type.'-'.now()->format('Ymd').'.csv';
  $t->audit('report.exported','report',$t->id,['type'=>$type]);
  return response()->streamDownload(function()use($t,$type){
    $f=fopen('php://output','w');fwrite($f,"\xEF\xBB\xBF");
    if($type==='crew'){
     abort_unless($t->type==='agency',403);
     fputcsv($f,['Crew ID','Full Name','Rank','Nationality','Status']);
     $t->crew()->with('rank')->orderBy('id')->chunk(200,function($rows)use($f){foreach($rows as $c)fputcsv($f,[$this->safe($c->crew_id),$this->safe($c->full_name),$this->safe($c->rank?->name),$this->safe($c->nationality),$this->safe($c->status)]);});
    }elseif($type==='vacancies'){
     fputcsv($f,['Vacancy ID','Vessel','Rank','Status','Slots']);
     $t->vacancies()->with('rank')->orderBy('id')->chunk(200,function($rows)use($f){foreach($rows as $v)fputcsv($f,[$v->vacancy_code,$this->safe($v->vessel),$this->safe($v->rank?->name),$v->status,$v->slots]);});
    }else{
     fputcsv($f,['Application ID','Crew ID','Vacancy ID','Stage']);
     $t->applications()->with('crew')->orderBy('id')->chunk(200,function($rows)use($f){foreach($rows as $a)fputcsv($f,[$a->id,$this->safe($a->crew?->crew_id),$a->vacancy_id,$a->status]);});
    }
    fclose($f);
  },$filename,['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'no-store']);
 }
 private function safe($v):string
 {
  $s=(string)($v??'');
  return preg_match('/^[=+@\-\t\r]/',$s)?"'".$s:$s;
 }
 public function match(Request $r,int $vacancy)
 {
  $t=$this->t($r);$t->authorize('crew.view');abort_unless($t->type==='agency',403);
  $v=Vacancy::publicOpen()->findOrFail($vacancy);
  $rows=$t->crew()->where('rank_id',$v->rank_id)
      ->when($v->nationality && $v->nationality!=='Any',fn($q)=>$q->where('nationality',$v->nationality))
      ->with('rank')->paginate(20)->withQueryString();
  return view('tenants.match',['tenant'=>$t,'tenantRole'=>$t->type,'tenantName'=>$t->organization->company,
   'vacancy'=>$v,'rows'=>$rows]);
 }
}
