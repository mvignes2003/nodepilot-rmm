<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    use \App\Traits\HandlesDataTables;

    public function index(Request $request)
    {
        $query = Role::with(['permissions']);

        // Export column map
        $exportColumns = [
            'id' => 'ID',
            'name' => 'Role Name',
        ];

        // 0. Server-Side Export requests
        if ($request->input('action') === 'export_csv') {
            return $this->exportToCsv($request, $query, $exportColumns, 'roles_export.csv');
        }
        if ($request->input('action') === 'export_excel') {
            return $this->exportToExcel($request, $query, $exportColumns, null, 'roles_export.xlsx');
        }
        if ($request->input('action') === 'export_pdf') {
            return $this->exportToPdf($request, $query, $exportColumns, 'roles_export.pdf');
        }

        // 1. FAST Filter Options request
        if ($request->has('get_filter_options')) {
            return $this->getFilterOptions($query, ['name']);
        }

        // 2. FAST AJAX Data request
        if ($request->ajax() && $request->has('draw')) {
            return $this->dataTableResponse($request, $query, [
                1 => 'id',
                2 => 'name',
            ]);
        }

        return view('roles.index');
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy(function ($permission) {
            $separator = str_contains($permission->name, '_') ? '_' : ' ';
            $parts = explode($separator, $permission->name, 2);

            return $parts[1] ?? 'other';
        });

        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        try {
            $role = Role::create(['name' => $request->name]);

            if ($request->has('permissions')) {
                $role->syncPermissions($request->permissions);
            }

            return redirect()->route('roles.index')->with('success', 'Role created successfully!');
        } catch (\Exception $e) {
            \Log::error('Role creation failed', ['error' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Failed to create role: '.$e->getMessage());
        }
    }

    public function show(Role $role)
    {
        $role->load('permissions');

        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy(function ($permission) {
            $separator = str_contains($permission->name, '_') ? '_' : ' ';
            $parts = explode($separator, $permission->name, 2);

            return $parts[1] ?? 'other';
        });
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,'.$role->id],
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        try {
            $role->update(['name' => $request->name]);
            $role->syncPermissions($request->permissions ?? []);

            return redirect()->route('roles.index')->with('success', 'Role updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Role update failed', ['id' => $role->id, 'error' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Failed to update role: '.$e->getMessage());
        }
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return redirect()->route('roles.index')->with('error', 'Cannot delete Super Admin role!');
        }

        if ($role->users()->count() > 0) {
            return redirect()->route('roles.index')->with('error', 'Cannot delete role with assigned users!');
        }

        try {
            $role->delete();

            return redirect()->route('roles.index')->with('success', 'Role deleted successfully!');
        } catch (\Exception $e) {
            \Log::error('Role deletion failed', ['id' => $role->id, 'error' => $e->getMessage()]);

            return redirect()->back()->with('error', 'Failed to delete role: '.$e->getMessage());
        }
    }
}
