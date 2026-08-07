<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Super Admin Role
        // Note: Permissions are not explicitly synced here because
        // AppServiceProvider uses Gate::before to implicitly grant all permissions to Super Admin.
        Role::firstOrCreate(['name' => 'Super Admin']);
    }
}
