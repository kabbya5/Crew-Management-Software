<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
/**
 * Expands an existing restricted status ENUM to a varchar preserving every value.
 * Requires review on a staging copy of the production database before applying.
 */
return new class extends Migration {
 public function up(): void {
  if(Schema::hasTable('salaries') && Schema::hasColumn('salaries','status')) {
   Schema::table('salaries', function(Blueprint $t) {$t->string('status',32)->default('draft')->change();});
  }
  if(Schema::hasTable('agencies') && Schema::hasColumn('agencies','status')) {
   // Preserve pending/approved/rejected and permit explicit Super Admin suspension.
   Schema::table('agencies', function(Blueprint $t) {$t->string('status',32)->default('pending')->change();});
  }
 }
 public function down():void {/* Data-preserving forward-only correction. */}
};
