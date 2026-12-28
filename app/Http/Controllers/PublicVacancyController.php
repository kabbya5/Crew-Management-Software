<?php
namespace App\Http\Controllers;
use App\Models\Vacancy;
use App\Models\Rank;
use App\Models\CrewApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicVacancyController extends Controller
{
 private function open(){return Vacancy::with(['rank','vessel'])->publicOpen();}
 public function index(Request $r)
 {
  $rows=$this->open()
   ->when($r->filled('search'),fn($q)=>$q->where(fn($x)=>$x->where('title','like','%'.trim($r->search).'%')
     ->orWhere('vessel','like','%'.trim($r->search).'%')->orWhere('client','like','%'.trim($r->search).'%')
     ->orWhereHas('vessel',fn($v)=>$v->where('name','like','%'.trim($r->search).'%')->orWhere('imo_number','like','%'.trim($r->search).'%'))))
   ->when($r->filled('rank_id'), fn($q)=>$q->where('rank_id', (int)$r->rank_id))
   ->with('applications:crew_id,vacancy_id')->orderByDesc('is_pinned')->orderByDesc('id')->paginate(15)->withQueryString();
  return view('vacancy.index',['vacancies'=>$rows,'search'=>(string)$r->input('search',''),
    'ranks'=>Rank::orderBy('name')->get(['id','name'])]);
 }
 public function show(int $vacancy)
 {
  $v=$this->open()->findOrFail($vacancy);
  return view('tenants.public-vacancy',['vacancy'=>$v]);
 }
 public function apply(Request $r,int $vacancy)
 {
  $v=$this->open()->findOrFail($vacancy);
  $user=$r->user();abort_unless($user,401);
  abort_unless($user->role==='user',403,'Apply using a Seafarer account.');
  $crew=$user->crew;
  if(!$crew)return redirect()->route('crews.create')->with('error','Complete your CV first.');
  if(!$crew->rank_id||!$crew->nationality)return redirect()->route('crews.create')->with('error','Complete your maritime profile first.');
  DB::transaction(function()use($crew,$v){
    $existing=CrewApplication::where('crew_id',$crew->id)->where('vacancy_id',$v->id)->exists();
    abort_if($existing,422,'You have already applied to this vacancy.');
    CrewApplication::create(['crew_id'=>$crew->id,'vacancy_id'=>$v->id,'status'=>'applied']);
  });
  return back()->with('success','Your application was submitted.');
 }
}
