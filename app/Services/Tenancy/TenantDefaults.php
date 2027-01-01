<?php

namespace App\Services\Tenancy;

use Illuminate\Support\Facades\DB;

final class TenantDefaults
{
    /** Idempotent role initialization; organization owner is implicit and unaffected. */
    public static function initialize(string $type, int $id): void
    {
        $groups = $type === 'agency'
            ? ['manager' => PermissionCatalog::AGENCY_DEFAULT, 'recruiter' => ['dashboard.view', 'crew.view', 'crew.manage', 'documents.view', 'documents.manage', 'vacancies.view', 'applications.view', 'applications.manage', 'alerts.view'], 'finance' => ['dashboard.view', 'payroll.view', 'payroll.create', 'payroll.dispatch', 'reports.view'], 'viewer' => ['dashboard.view', 'reports.view']]
            : ['manager' => PermissionCatalog::SHIPOWNER_DEFAULT, 'recruiter' => ['dashboard.view', 'vacancies.view', 'vacancies.manage', 'applications.view', 'applications.manage'], 'finance' => ['dashboard.view', 'payroll.view', 'payroll.create', 'payroll.dispatch', 'reports.view'], 'viewer' => ['dashboard.view', 'reports.view']];
        foreach ($groups as $slug => $permissions) {
            $role = DB::table('tenant_roles')->where('organization_type', $type)->where('organization_id', $id)->where('slug', $slug)->first();
            if (!$role) {
                $roleId = DB::table('tenant_roles')->insertGetId(['organization_type' => $type, 'organization_id' => $id, 'slug' => $slug, 'name' => ucfirst($slug), 'is_system' => true, 'created_at' => now(), 'updated_at' => now()]);
                foreach ($permissions as $permission) DB::table('tenant_role_permissions')->insert(['tenant_role_id' => $roleId, 'permission' => $permission]);
            }
        }
    }
}
