<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Draft additive compatibility migration.
 * SAFETY: Never edits or removes existing columns, crew IDs, salary rows, applications or account roles.
 * Deployment gate: run read-only schema preflight and perform a migration dry-run on a staging snapshot.
 */
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'phone')) $table->string('phone', 30)->nullable()->index();
                if (!Schema::hasColumn('users', 'country')) $table->string('country', 120)->nullable();
            });
        }

        if (Schema::hasTable('shipowners')) {
            Schema::table('shipowners', function (Blueprint $table) {
                if (!Schema::hasColumn('shipowners', 'name')) $table->string('name', 180)->nullable();
                if (!Schema::hasColumn('shipowners', 'company')) $table->string('company', 180)->nullable();
                if (!Schema::hasColumn('shipowners', 'email')) $table->string('email', 180)->nullable();
                if (!Schema::hasColumn('shipowners', 'phone')) $table->string('phone', 30)->nullable();
                if (!Schema::hasColumn('shipowners', 'address')) $table->text('address')->nullable();
            });
        }

        if (Schema::hasTable('crews') && !Schema::hasColumn('crews', 'status')) {
            Schema::table('crews', fn (Blueprint $table) => $table->string('status', 60)->nullable()->index());
        }

        if (Schema::hasTable('vacancies')) {
            Schema::table('vacancies', function (Blueprint $table) {
                if (!Schema::hasColumn('vacancies', 'vessel_id')) $table->foreignId('vessel_id')->nullable()->index();
                if (!Schema::hasColumn('vacancies', 'deadline')) $table->date('deadline')->nullable();
                if (!Schema::hasColumn('vacancies', 'is_pinned')) $table->boolean('is_pinned')->default(false);
            });
        }
    }

    public function down(): void
    {
        // Deliberately no-op: rolling back a compatibility migration must not delete live data.
        // Reversal, if required, must be reviewed as a separate explicitly approved migration.
    }
};
