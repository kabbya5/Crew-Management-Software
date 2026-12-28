<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
/** Fix a fresh-install ordering conflict: crews FK references ranks before old ranks migration. */
return new class extends Migration {
 public function up():void {
  if(!Schema::hasTable('ranks')) Schema::create('ranks',function(Blueprint $t){
   $t->id();$t->string('name')->unique();$t->boolean('status')->default(true);$t->timestamps();
  });
 }
 public function down():void {/* Retain ranks history and rows. */}
};
