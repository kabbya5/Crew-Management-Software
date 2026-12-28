<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ContactController extends Controller {
 public function send(Request $request){
  $d=$request->validate(['name'=>['required','string','max:180'],
   'email'=>['required','email','max:180'],'message'=>['required','string','min:10','max:3000'],
   'website'=>['nullable','max:0']]);
  unset($d['website']);
  DB::table('contact_messages')->insert($d+['created_at'=>now(),'updated_at'=>now()]);
  return back()->with('success','Your message was received.');
 }
}
