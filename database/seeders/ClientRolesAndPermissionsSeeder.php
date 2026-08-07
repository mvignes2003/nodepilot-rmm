<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class ClientRolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create specific permission for Agent downloading
        Permission::firstOrCreate(['name' => 'download agent']);

        // Client Role
        $clientRole = Role::firstOrCreate(['name' => 'Client']);
        $clientRole->givePermissionTo('download agent');
    }
}
