<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class ClusterRolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create specific permissions for Clusters
        $permissions = [
            'cluster_viewAny',
            'cluster_view',
            'cluster_create',
            'cluster_edit',
            'cluster_delete',
            'cluster_control', // For Wake, Restart, Shutdown bulk operations
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 1. Cluster User Role (View Any, View, and Create)
        $clusterUserRole = Role::firstOrCreate(['name' => 'Cluster User']);
        $clusterUserRole->syncPermissions([
            'cluster_viewAny',
            'cluster_view',
            'cluster_create',
        ]);

        // 2. Cluster Manager Role (View Any, View, Create, and Edit)
        $clusterManagerRole = Role::firstOrCreate(['name' => 'Cluster Manager']);
        $clusterManagerRole->syncPermissions([
            'cluster_viewAny',
            'cluster_view',
            'cluster_create',
            'cluster_edit',
        ]);

        // 3. Cluster Admin Role (All Cluster Permissions & Control)
        $clusterAdminRole = Role::firstOrCreate(['name' => 'Cluster Admin']);
        $clusterAdminRole->syncPermissions($permissions);
    }
}
