<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
 private function t(Request $r):TenantContext{return $r->attributes->get('tenantContext');}
 public function upload(Request $r)
 {
  $t=$this->t($r);
  abort_unless($t->owner||$t->permits('profile.update'),403);
  $data=$r->validate([
   'document_type'=>['required','string','max:120'],'reference_number'=>['nullable','string','max:160'],
   'issued_at'=>['nullable','date'],'expires_at'=>['nullable','date','after_or_equal:issued_at'],
   'file'=>['required','file','mimes:pdf,jpg,jpeg,png,webp','max:10240']]);
  $file=$r->file('file');
  $path=$file->store('tenants/'.$t->type.'/'.$t->id.'/registration','local');
  $id=DB::table('organization_documents')->insertGetId([
    'organization_type'=>$t->type,'organization_id'=>$t->id,
    'document_type'=>$data['document_type'],'reference_number'=>$data['reference_number']??null,
    'issued_at'=>$data['issued_at']??null,'expires_at'=>$data['expires_at']??null,
    'private_storage_path'=>$path,'original_filename'=>$file->getClientOriginalName(),
    'mime_type'=>$file->getMimeType(),'bytes'=>$file->getSize(),
    'uploaded_by'=>$t->user->id,'created_at'=>now(),'updated_at'=>now()]);
  $t->audit('organization.document_uploaded','organization_document',$id);
  return back()->with('success','Private verification document uploaded.');
 }
 public function download(Request $r,int $id)
 {
  $t=$this->t($r);
  abort_unless($t->owner||$t->permits('profile.update'),403);
  $doc=DB::table('organization_documents')->where('organization_type',$t->type)
     ->where('organization_id',$t->id)->where('id',$id)->first();
  abort_unless($doc,404);
  $path=$doc->private_storage_path;
  abort_unless(str_starts_with($path,'tenants/'.$t->type.'/'.$t->id.'/registration/')
      && Storage::disk('local')->exists($path),404);
  $t->audit('organization.document_downloaded','organization_document',$id);
  return Storage::disk('local')->download($path,$doc->original_filename);
 }
}
