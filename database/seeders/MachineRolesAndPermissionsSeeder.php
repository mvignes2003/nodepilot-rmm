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
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // User Role
        $userRole = Role::firstOrCreate(['name' => 'Machine User']);
        $userRole->givePermissionTo([
            'machine_viewAny',
            'machine_view',
            'machine_create',
            'download agent',
        ]);

        // Manager Role
        $managerRole = Role::firstOrCreate(['name' => 'Machine Manager']);
        $managerRole->givePermissionTo([
            'machine_viewAny',
            'machine_view',
            'machine_create',
            'machine_edit',
            'download agent',
        ]);

        // Admin Role
        $adminRole = Role::firstOrCreate(['name' => 'Machine Admin']);
        $adminRole->givePermissionTo($permissions); // All machine permissions
        $adminRole->givePermissionTo('download agent');
    }
}
