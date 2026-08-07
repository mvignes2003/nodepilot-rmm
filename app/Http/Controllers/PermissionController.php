<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    use \App\Traits\HandlesDataTables;

    public function index(Request $request)
    {
        $query = Permission::query();

        // Export column map
        $exportColumns = [
            'id' => 'ID',
            'name' => 'Permission Name',
        ];

        // 0. Server-Side Export requests
        if ($request->input('action') === 'export_csv') {
            return $this->exportToCsv($request, $query, $exportColumns, 'permissions_export.csv');
        }
        if ($request->input('action') === 'export_excel') {
            return $this->exportToExcel($request, $query, $exportColumns, null, 'permissions_export.xlsx');
        }
        if ($request->input('action') === 'export_pdf') {
            return $this->exportToPdf($request, $query, $exportColumns, 'permissions_export.pdf');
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

        return view('permissions.index');
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        try {
            Permission::create(['name' => $request->name]);

            return redirect()->route('permissions.index')->with('success', 'Permission created successfully!');
        } catch (\Exception $e) {
            \Log::error('Permission creation failed', ['error' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Failed to create permission: '.$e->getMessage());
        }
    }

    public function show(Permission $permission)
    {
        $permission->load('roles');

        return view('permissions.show', compact('permission'));
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name,'.$permission->id],
        ]);

        try {
            $permission->update(['name' => $request->name]);

            return redirect()->route('permissions.index')->with('success', 'Permission updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Permission update failed', ['id' => $permission->id, 'error' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Failed to update permission: '.$e->getMessage());
        }
    }

    public function destroy(Permission $permission)
    {
        try {
            $permission->delete();

            return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully!');
        } catch (\Exception $e) {
            \Log::error('Permission deletion failed', ['id' => $permission->id, 'error' => $e->getMessage()]);

            return redirect()->back()->with('error', 'Failed to delete permission: '.$e->getMessage());
        }
    }
}
