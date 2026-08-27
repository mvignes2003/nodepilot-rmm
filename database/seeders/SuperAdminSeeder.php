<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Super Admin Role
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);

        // 2. Create or Update the Administrator User
        $adminUser = User::updateOrCreate(
            ['email' => 'nodepilot@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('N0d3Pil@'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 3. Assign Super Admin Role
        if (!$adminUser->hasRole('Super Admin')) {
            $adminUser->assignRole($superAdminRole);
        }
    }
}
