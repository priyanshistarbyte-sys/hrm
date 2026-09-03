<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $user  = Role::firstOrCreate(['name' => 'Employee']);

        $admin->syncPermissions([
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
            'profile-manage',
            'employee-manage',
            'employee-create',
            'employee-edit',
            'employee-delete',
            'notification-manage',
            'notification-delete',
            'attendance-manage',
        ]);

        $user->syncPermissions([
            'dashboard-manage',
            'leave-manage',
            'leave-create',
            'payslip-manage',
            'notification-manage',
            'notification-delete',
            'profile-manage',
            'payslip-show',
            'payslip-download',
            'attendance-manage',
        ]);
    }
}