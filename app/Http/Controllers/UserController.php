<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use \App\Traits\HandlesDataTables;

    public function index(Request $request)
    {
        $query = User::with(['roles']);

        // Export column map (fields => labels)
        $exportColumns = [
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'Email',
            'roles.name' => 'Role',
            'created_at' => 'Joined Date',
        ];

        // 0. Server-Side Export requests
        if ($request->input('action') === 'export_csv') {
            return $this->exportToCsv($request, $query, $exportColumns, 'users_export.csv');
        }

        if ($request->input('action') === 'export_excel') {
            return $this->exportToExcel($request, $query, $exportColumns, null, 'users_export.xlsx');
        }

        if ($request->input('action') === 'export_pdf') {
            return $this->exportToPdf($request, $query, $exportColumns, 'users_export.pdf');
        }

        // 1. Filter Options request
        if ($request->has('get_filter_options')) {
            return $this->getFilterOptions($query, ['name', 'email', 'roles.name']);
        }

        // 2. AJAX DataTable request
        // Column index 0 = checkbox (null/skip), real columns start at 1
        if ($request->ajax() && $request->has('draw')) {
            return $this->dataTableResponse($request, $query, [
                // 0 => checkbox column (omitted so filters/sorting on it are ignored)
                1 => 'id',
                2 => 'name',
                3 => 'email',
                4 => 'roles.name',
                5 => 'created_at',
            ]);
        }

        return view('users.index');
    }

    public function create()
    {
        $roles = Role::all();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['exists:roles,name'],
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_active' => 1,
            ]);

            $user->assignRole($request->roles);

            return redirect()->route('users.index')->with('success', 'User created successfully!');
        } catch (\Exception $e) {
            \Log::error('User creation failed', ['error' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Failed to create user: '.$e->getMessage());
        }
    }

    public function show(User $user)
    {
        $user->load('roles.permissions');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['exists:roles,name'],
        ]);

        try {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            // Get roles managed by this app (visible in the form)
            $appRoles = Role::pluck('name')->toArray();
            // Get user's current roles that belong to OTHER apps (not in our role list)
            $otherAppRoles = $user->roles->pluck('name')->diff($appRoles)->toArray();
            // Sync: keep other-app roles + assign selected roles from this app
            $user->syncRoles(array_merge($otherAppRoles, $request->roles));

            return redirect()->route('users.index')->with('success', 'User updated successfully!');
        } catch (\Exception $e) {
            \Log::error('User update failed', ['id' => $user->id, 'error' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Failed to update user: '.$e->getMessage());
        }
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'You cannot delete your own account!');
        }

        try {
            $user->delete();

            return redirect()->route('users.index')->with('success', 'User deleted successfully!');
        } catch (\Exception $e) {
            Log::error('User deletion failed', ['id' => $user->id, 'error' => $e->getMessage()]);

            return redirect()->back()->with('error', 'Failed to delete user: '.$e->getMessage());
        }
    }
}
