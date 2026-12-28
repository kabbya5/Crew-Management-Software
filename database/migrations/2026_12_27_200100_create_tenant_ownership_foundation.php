<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * DRAFT: additive ownership only; legacy NULL values intentionally remain unassigned.
 * No tenant access is granted by this migration. Safe ownership must be established separately.
 */
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('crews') && !Schema::hasColumn('crews', 'agency_id')) {
            Schema::table('crews', fn (Blueprint $table) => $table->unsignedBigInteger('agency_id')->nullable()->index());
        }
        if (Schema::hasTable('vessels') && !Schema::hasColumn('vessels', 'shipowner_id')) {
            Schema::table('vessels', fn (Blueprint $table) => $table->unsignedBigInteger('shipowner_id')->nullable()->index());
        }
        if (Schema::hasTable('vacancies')) {
            Schema::table('vacancies', function (Blueprint $table) {
                if (!Schema::hasColumn('vacancies', 'shipowner_id')) $table->unsignedBigInteger('shipowner_id')->nullable()->index();
                if (!Schema::hasColumn('vacancies', 'agency_id')) $table->unsignedBigInteger('agency_id')->nullable()->index();
            });
        }

        if (!Schema::hasTable('tenant_roles')) {
            Schema::create('tenant_roles', function (Blueprint $table) {
                $table->id();
                $table->string('organization_type', 20);
                $table->unsignedBigInteger('organization_id');
                $table->string('slug', 70);
                $table->string('name', 100);
                $table->boolean('is_system')->default(false);
                $table->timestamps();
                $table->unique(['organization_type', 'organization_id', 'slug'], 'tenant_roles_org_slug_unique');
            });
        }
        if (!Schema::hasTable('tenant_role_permissions')) {
            Schema::create('tenant_role_permissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tenant_role_id')->constrained('tenant_roles')->cascadeOnDelete();
                $table->string('permission', 120);
                $table->unique(['tenant_role_id', 'permission'], 'tenant_role_permission_unique');
            });
        }
        if (!Schema::hasTable('tenant_memberships')) {
            Schema::create('tenant_memberships', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('organization_type', 20);
                $table->unsignedBigInteger('organization_id');
                $table->foreignId('tenant_role_id')->nullable()->constrained('tenant_roles')->nullOnDelete();
                $table->string('status', 30)->default('active');
                $table->timestamps();
                $table->unique(['user_id', 'organization_type', 'organization_id'], 'tenant_membership_user_org_unique');
                $table->index(['organization_type', 'organization_id'], 'tenant_member_org_index');
            });
        }
        if (!Schema::hasTable('crew_access_grants')) {
            Schema::create('crew_access_grants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('shipowner_id')->constrained('shipowners')->cascadeOnDelete();
                $table->foreignId('crew_id')->constrained('crews')->cascadeOnDelete();
                $table->boolean('can_view')->default(true);
                $table->boolean('can_download')->default(false);
                $table->timestamp('expires_at');
                $table->timestamp('revoked_at')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->unique(['shipowner_id', 'crew_id'], 'crew_grant_shipowner_crew_unique');
                $table->index(['expires_at', 'revoked_at'], 'crew_grant_expiry_index');
            });
        }
        if (!Schema::hasTable('tenant_audit_logs')) {
            Schema::create('tenant_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('organization_type', 20)->nullable();
                $table->unsignedBigInteger('organization_id')->nullable();
                $table->string('action', 120);
                $table->string('subject_type', 100)->nullable();
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->json('metadata')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
                $table->index(['organization_type', 'organization_id', 'created_at'], 'tenant_audit_org_index');
            });
        }
        if (!Schema::hasTable('organization_documents')) {
            Schema::create('organization_documents', function (Blueprint $table) {
                $table->id();
                $table->string('organization_type', 20);
                $table->unsignedBigInteger('organization_id');
                $table->string('document_type', 120);
                $table->string('reference_number', 160)->nullable();
                $table->date('issued_at')->nullable();
                $table->date('expires_at')->nullable();
                $table->string('private_storage_path');
                $table->string('original_filename');
                $table->string('mime_type', 120);
                $table->unsignedBigInteger('bytes');
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
                $table->index(['organization_type', 'organization_id'], 'org_doc_tenant_index');
            });
        }
    }

    public function down(): void
    {
        // No-op by design: no irreversible data removal on routine rollback.
        // A reviewed reversal procedure is required after a staging snapshot.
    }
};
