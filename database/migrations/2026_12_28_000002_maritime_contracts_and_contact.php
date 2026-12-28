<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('crew_contracts')) Schema::create('crew_contracts',function(Blueprint $t){
   $t->id();$t->foreignId('crew_id')->constrained('crews')->restrictOnDelete();
   $t->foreignId('vacancy_id')->nullable()->constrained('vacancies')->nullOnDelete();
   $t->foreignId('application_id')->nullable()->constrained('crew_applications')->nullOnDelete();
   $t->foreignId('vessel_id')->nullable()->constrained('vessels')->restrictOnDelete();
   $t->unsignedBigInteger('shipowner_id')->nullable()->index();$t->unsignedBigInteger('agency_id')->nullable()->index();
   $t->date('sign_on');$t->date('planned_sign_off');$t->date('sign_off')->nullable();
   $t->string('vessel_name')->nullable();
   $t->string('joining_port')->nullable();$t->string('sign_off_port')->nullable();
   $t->string('status',30)->default('onboard');$t->string('reason')->nullable();
   $t->string('currency',3)->default('USD');$t->decimal('monthly_salary',14,2);
   $t->string('signed_contract_file')->nullable();$t->date('next_available')->nullable();
   $t->string('settlement_status',30)->default('pending');$t->timestamps();
   $t->index(['crew_id','status']);$t->index(['vessel_id','status']);
  });
  if (!Schema::hasTable('contact_messages')) Schema::create('contact_messages',function(Blueprint $t){
   $t->id();$t->string('name');$t->string('email');$t->text('message');$t->timestamp('read_at')->nullable();$t->timestamps();
  });
 }
 public function down():void { /* data preservation — reviewed rollback only */ }
};
