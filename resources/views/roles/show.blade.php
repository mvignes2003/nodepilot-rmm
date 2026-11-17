<x-app-layout>
    <x-slot name="header">
        Role Details
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('roles.index') }}" class="text-decoration-none text-secondary">Roles</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">{{ $role->name }}</span>
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h5 class="mb-0 fw-bold">Role Details: {{ $role->name }}</h5>
                    <div>
                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">ID</div>
                    <div class="col-md-9">{{ $role->id }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Role Name</div>
                    <div class="col-md-9">
                        <span class="badge {{ $role->name === 'Super Admin' ? 'bg-danger' : 'bg-primary' }} rounded-pill px-3 py-2">
                            {{ $role->name }}
                        </span>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Created At</div>
                    <div class="col-md-9">{{ $role->created_at->format('F j, Y, g:i a') }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Permissions</div>
                    <div class="col-md-9">
                        @if($role->name === 'Super Admin')
                            <span class="badge bg-success rounded-pill px-3 py-2">All Permissions</span>
                        @else
                            @if($role->permissions->count() > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($role->permissions as $permission)
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">{{ $permission->name }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">No permissions assigned</span>
                            @endif
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
