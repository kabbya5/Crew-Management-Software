<?php
namespace App\Http\Controllers;
use App\Models\Crew;
use App\Models\TenantMembership;
use App\Models\Agency;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Private crew media. Legacy public media require inventory and relocation. */
class CrewMediaController extends Controller
{
 public function show(Request $r,Crew $crew,string $kind,int $id=0)
 {
  $user=$r->user();abort_unless($user,401);
  $admin=$user->role==='admin'||$user->hasRole('super-admin')||$user->hasRole('platform-admin');
  $self=(int)$crew->user_id===$user->id;
  $agency=false;
  if($crew->agency_id){
   try{
    $scope=TenantContext::resolve($user,'agency');
    $scope->requireApproved();
    $agency=$scope->id===(int)$crew->agency_id &&
       $scope->permits($kind==='photo' ? 'crew.view' : 'documents.view');
   }catch(\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e){
    $agency=false;
   }
  }
  abort_unless($admin||$self||$agency,403);
  $item=match($kind){
   'photo'=>$crew,
   'document'=>$crew->documents()->findOrFail($id),
   'stcw'=>$crew->stcws()->findOrFail($id),
   default=>abort(404)
  };
  $path=$kind==='photo'?$item->photo:$item->file_path;
  abort_unless($path&&str_starts_with($path,'tenants/')&&Storage::disk('local')->exists($path),404);
  return $kind==='photo' ? Storage::disk('local')->response($path)
   : Storage::disk('local')->download($path);
 }
}
