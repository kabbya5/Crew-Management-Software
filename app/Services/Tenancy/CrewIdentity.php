<?php
namespace App\Services\Tenancy;
use App\Models\Crew;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class CrewIdentity
{
 /** Permanent ID generated from committed primary key, never from row order. */
 public static function create(array $data): Crew
 {
  return DB::transaction(function()use($data){
   $data['crew_id']='PENDING-'.Str::uuid();
   $crew=Crew::create($data);
   $crew->forceFill(['crew_id'=>'CR-'.str_pad((string)$crew->id,6,'0',STR_PAD_LEFT)])->save();
   return $crew;
  });
 }
}
