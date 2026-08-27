<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class MachineRolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create specific permissions for Machines
        $permissions = [
            'machine_viewAny',
            'machine_view',
            'machine_create',
            'machine_edit',
            'machine_delete',
            'machine_control', // For Wake, Restart, Shutdown
            'download agent',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Machine User (Machines only)
        $userRole = Role::firstOrCreate(['name' => 'Machine User']);
        $userRole->syncPermissions([
            'machine_viewAny',
            'machine_view',
            'machine_create',
            'download agent',
        ]);

        // Machine Manager (Machines only)
        $managerRole = Role::firstOrCreate(['name' => 'Machine Manager']);
        $managerRole->syncPermissions([
            'machine_viewAny',
            'machine_view',
            'machine_create',
            'machine_edit',
            'download agent',
        ]);

        // Machine Admin (Machines only)
        $adminRole = Role::firstOrCreate(['name' => 'Machine Admin']);
        $adminRole->syncPermissions($permissions); // Machine permissions only
    }
}
