<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'role-manage',
            'role-create',
            'role-edit',
            'role-delete',
            'dashboard-manage',
            'user-manage',
            'user-create',
            'user-edit',
            'user-delete',
            'user-reset-password',
            'leave-manage',
            'leave-create',
            'leave-edit',
            'leave-delete',
            'payslip-manage',
            'payslip-create',
            'payslip-show',
            'payslip-download',
            'leave-status-update',
            'notification-manage',
            'notification-delete',
            'profile-manage',
            'employee-manage',
            'employee-create',
            'employee-edit',
            'employee-delete',
            'attendance-manage',
            
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}