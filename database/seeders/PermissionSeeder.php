<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            'crews' => [
                'view',
                'create',
                'edit',
                'document_correction',
                'status_edit',
            ],
            'document_required' => [
                'view',
                'create',
                'update',
            ],

            'organizations' => [
                'view',
                'create',
                'edit',
                'delete',
            ],

            'vacancies' => [
                'view',
                'create',
                'edit',
                'delete',
                'match',
                'apply',
                'is_pinned',
            ],

            'applications' => [
                'view',
                'edit',
                'shortlist',
                'interview',
                'princpal_appval',
                'withdraw',
                'medical_document',
                'sign_on',
                'onboard',
                'reject',
            ],

            'cadets' => [
                'view',
                'create',
                'edit',
                'delete',
                'cancle',
                'enroll',
                'attendance',
                'attendance_edit',
                'attendance_delete',
            ],

            'payrolls' => [
                'view',
                'create',
                'edit',
                'delete',
                'conplete_contact',
                'daft',
                'authorize',
                'approve',
                'confirm',
                'finance_dispatch',
            ],

            'coordination_logs' => [
                'view',
                'create',
                'edit',
                'delete',
            ],


            'vessels' => [
                'view',
                'create',
                'edit',
                'delete',
            ],

            'tasks' => [
                'view',
                'create',
                'edit',
                'delete',
            ],

            'users' => [
                'view',
                'create',
                'edit',
                'delete',
            ],

            'companies' => [
                'view',
                'create',
                'edit',
                'delete',
            ],

            'roles' => [
                'view',
                'create',
                'edit',
                'delete',
            ],

            'reports' => [
                'view',
                'export',
            ],

            'settings' => [
                'view',
                'edit',
            ],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(
                    ['slug' => "$module.$action"],
                    [
                        'module' => $module,
                        'name' => ucfirst($module) . ' ' . ucfirst($action),
                    ]
                );
            }
        }
    }
}
