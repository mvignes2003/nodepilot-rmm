<x-app-layout>
    <x-slot name="header">
        Edit Role
    </x-slot>

    <style>
        .perm-tile {
            transition: all 0.15s ease-in-out;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            border-radius: 8px;
        }
        .perm-tile:hover {
            border-color: #cbd5e1;
            background-color: #f8fafc;
        }
        .perm-tile.is-active {
            background-color: #f0f7ff !important;
            border-color: #93c5fd !important;
        }
        .perm-tile input[type="checkbox"] {
            cursor: pointer;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-11 col-xl-10">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-white px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('roles.index') }}" class="text-decoration-none text-secondary">Roles & Permissions</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    Edit
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <h5 class="mb-1 fw-bold">Edit Role: <span class="text-primary">{{ $role->name }}</span></h5>
                        <p class="text-muted small mb-0">Select the permissions you wish to grant to this role</p>
                    </div>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back to Roles
                    </a>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('roles.update', $role) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" required {{ $role->name === 'Super Admin' ? 'readonly' : '' }} style="max-width: 450px;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="form-label fw-bold mb-0">Permissions by Module</label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="toggleAllPermissions">
                                <i class="bi bi-check2-all me-1"></i> Select / Deselect All
                            </button>
                        </div>
                        
                        <div class="row g-3">
                            @foreach($groupedPermissions as $groupName => $perms)
                                <div class="col-12 col-lg-6">
                                    <div class="card h-100 border shadow-none" style="border-radius: 10px; background: #ffffff;">
                                        <div class="card-header bg-light bg-opacity-75 border-bottom d-flex justify-content-between align-items-center py-2 px-3">
                                            <div class="fw-bold text-dark d-flex align-items-center" style="font-size: 0.9rem;">
                                                @if($groupName === 'Machines')
                                                    <i class="bi bi-pc-display text-primary me-2"></i>
                                                @elseif($groupName === 'Clusters')
                                                    <i class="bi bi-diagram-3 text-info me-2"></i>
                                                @elseif($groupName === 'Users')
                                                    <i class="bi bi-people text-success me-2"></i>
                                                @elseif($groupName === 'Clients')
                                                    <i class="bi bi-buildings text-warning me-2"></i>
                                                @elseif($groupName === 'Roles & Permissions')
                                                    <i class="bi bi-shield-check text-danger me-2"></i>
                                                @else
                                                    <i class="bi bi-gear text-secondary me-2"></i>
                                                @endif
                                                <span>{{ $groupName }}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 text-primary fw-medium group-select-all" data-target="group-{{ Str::slug($groupName) }}" style="font-size: 0.8rem;">
                                                    Toggle All
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body p-2 p-sm-3">
                                            <div class="row g-2">
                                                @foreach($perms as $permission)
                                                    @php
                                                        $isChecked = in_array($permission->name, old('permissions', $rolePermissions));
                                                        // Format readable action label
                                                        $label = $permission->name;
                                                        if (str_contains($label, '_')) {
                                                            $parts = explode('_', $label, 2);
                                                            $action = $parts[1] ?? $label;
                                                            if ($action === 'viewAny') $label = 'View All / List';
                                                            elseif ($action === 'view') $label = 'View Details';
                                                            elseif ($action === 'control') $label = 'Power Control';
                                                            else $label = ucfirst($action);
                                                        } else {
                                                            $label = ucwords($label);
                                                        }
                                                    @endphp
                                                    <div class="col-12 col-sm-6">
                                                        <label class="perm-tile d-flex align-items-center p-2 px-3 h-100 {{ $isChecked ? 'is-active' : '' }}" for="perm_{{ $permission->id }}">
                                                            <input class="form-check-input perm-checkbox group-{{ Str::slug($groupName) }} me-2 mt-0" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" {{ $isChecked ? 'checked' : '' }} {{ $role->name === 'Super Admin' ? 'disabled' : '' }}>
                                                            <div class="lh-sm">
                                                                <div class="fw-medium text-dark" style="font-size: 0.85rem;">{{ $label }}</div>
                                                                <div class="text-muted" style="font-size: 0.72rem;">{{ $permission->name }}</div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if($role->name === 'Super Admin')
                            <div class="form-text text-muted mt-2">The Super Admin role inherently has all permissions.</div>
                        @endif
                        @error('permissions')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3 mt-4">
                        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary me-2 px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4" {{ $role->name === 'Super Admin' ? 'disabled' : '' }}>
                            <i class="bi bi-save me-1"></i> Update Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Highlight active tiles on change
            function updateTileState(checkbox) {
                const tile = checkbox.closest('.perm-tile');
                if (tile) {
                    if (checkbox.checked) {
                        tile.classList.add('is-active');
                    } else {
                        tile.classList.remove('is-active');
                    }
                }
            }

            document.querySelectorAll('.perm-checkbox').forEach(function(cb) {
                cb.addEventListener('change', function() {
                    updateTileState(this);
                });
            });

            // Group Toggle All
            document.querySelectorAll('.group-select-all').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetClass = this.getAttribute('data-target');
                    const checkboxes = document.querySelectorAll('.' + targetClass);
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    checkboxes.forEach(cb => {
                        cb.checked = !allChecked;
                        updateTileState(cb);
                    });
                });
            });

            // Global Select / Deselect All
            const toggleAllBtn = document.getElementById('toggleAllPermissions');
            if (toggleAllBtn) {
                toggleAllBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const checkboxes = document.querySelectorAll('.perm-checkbox');
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    checkboxes.forEach(cb => {
                        cb.checked = !allChecked;
                        updateTileState(cb);
                    });
                });
            }
        });
    </script>
</x-app-layout>
