<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Non-destructive additions. Existing unowned data stays unowned (NULL).
 * Preflight staging DB and backup before migration on any populated installation.
 */
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'phone')) {
            Schema::table('users', fn(Blueprint $t) => $t->string('phone',30)->nullable()->index());
        }
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'country')) {
            Schema::table('users', fn(Blueprint $t) => $t->string('country',120)->nullable());
        }
        if (Schema::hasTable('crews')) {
            if (!Schema::hasColumn('crews','agency_id')) {
                Schema::table('crews',fn(Blueprint $t)=>$t->foreignId('agency_id')->nullable()->index());
            }
            if (!Schema::hasColumn('crews','status')) {
                Schema::table('crews',fn(Blueprint $t)=>$t->string('status',60)->nullable()->index());
            }
        }
        if (Schema::hasTable('crews')) {
            if (!Schema::hasColumn('crews','total_service_days')) Schema::table('crews',fn(Blueprint $t)=>$t->unsignedInteger('total_service_days')->default(0));
            if (!Schema::hasColumn('crews','is_notify')) Schema::table('crews',fn(Blueprint $t)=>$t->boolean('is_notify')->default(false));
        }
        if (Schema::hasTable('shipowners')) {
            foreach (['name','company','email','phone'] as $column) {
                if (!Schema::hasColumn('shipowners',$column)) {
                    Schema::table('shipowners',fn(Blueprint $t)=>$t->string($column,180)->nullable());
                }
            }
            if (!Schema::hasColumn('shipowners','address')) Schema::table('shipowners',fn(Blueprint $t)=>$t->text('address')->nullable());
        }
        if (Schema::hasTable('vessels') && !Schema::hasColumn('vessels','shipowner_id')) {
            Schema::table('vessels',fn(Blueprint $t)=>$t->foreignId('shipowner_id')->nullable()->index());
        }
        if (Schema::hasTable('vacancies')) {
            if (!Schema::hasColumn('vacancies','shipowner_id')) Schema::table('vacancies',fn(Blueprint $t)=>$t->foreignId('shipowner_id')->nullable()->index());
            if (!Schema::hasColumn('vacancies','agency_id')) Schema::table('vacancies',fn(Blueprint $t)=>$t->foreignId('agency_id')->nullable()->index());
            if (!Schema::hasColumn('vacancies','vessel_id')) Schema::table('vacancies',fn(Blueprint $t)=>$t->foreignId('vessel_id')->nullable()->index());
            if (!Schema::hasColumn('vacancies','deadline')) Schema::table('vacancies',fn(Blueprint $t)=>$t->date('deadline')->nullable());
            if (!Schema::hasColumn('vacancies','is_pinned')) Schema::table('vacancies',fn(Blueprint $t)=>$t->boolean('is_pinned')->default(false));
        }
        if (Schema::hasTable('salaries')) {
            // Missing fields are referenced by the existing payroll code; do not touch salary amounts.
            $fields=['day'=>'date','payer'=>'string','draft_by'=>'foreign','draft_at'=>'timestamp',
                'authorized_by'=>'foreign','authorized_at'=>'timestamp',
                'dispatched_by'=>'foreign','dispatched_at'=>'timestamp',
                'confirmed_by'=>'foreign','confirmed_at'=>'timestamp',
                'dispatch_reference'=>'string','payment_reference'=>'string','contract_id'=>'foreign'];
            foreach ($fields as $field=>$type) {
                if (Schema::hasColumn('salaries',$field)) continue;
                Schema::table('salaries',function(Blueprint $t)use($field,$type){
                    if($type==='foreign')$t->unsignedBigInteger($field)->nullable()->index();
                    elseif($type==='timestamp')$t->timestamp($field)->nullable();
                    elseif($type==='date')$t->date($field)->nullable();
                    else $t->string($field,200)->nullable();
                });
            }
        }
    }
    public function down(): void
    {
        // Deliberately no destructive rollback; explicit signed change control required.
    }
};
