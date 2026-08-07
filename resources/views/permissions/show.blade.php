<x-app-layout>
    <x-slot name="header">
        Permission Details
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h5 class="mb-0 fw-bold">Permission Details: {{ $permission->name }}</h5>
                    <div>
                        <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 fw-bold text-muted">ID</div>
                    <div class="col-md-8">{{ $permission->id }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 fw-bold text-muted">Permission Name</div>
                    <div class="col-md-8">
                        <span class="badge bg-secondary rounded-pill px-3 py-2">
                            {{ $permission->name }}
                        </span>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 fw-bold text-muted">Created At</div>
                    <div class="col-md-8">{{ $permission->created_at->format('F j, Y, g:i a') }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 fw-bold text-muted">Assigned to Roles</div>
                    <div class="col-md-8">
                        @if($permission->roles->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($permission->roles as $role)
                                    <span class="badge {{ $role->name === 'Super Admin' ? 'bg-danger' : 'bg-primary' }} rounded-pill px-3 py-2">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted">Not assigned to any roles</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
