<x-app-layout>
    <x-slot name="header">
        User Details
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-white px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('users.index') }}" class="text-decoration-none text-secondary">Users Management</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    View
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h5 class="mb-0 fw-bold">User Details: {{ $user->name }}</h5>
                    <div>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">ID</div>
                    <div class="col-md-9">{{ $user->id }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Name</div>
                    <div class="col-md-9">{{ $user->name }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Email</div>
                    <div class="col-md-9">{{ $user->email }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Joined Date</div>
                    <div class="col-md-9">{{ $user->created_at->format('F j, Y, g:i a') }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Assigned Roles</div>
                    <div class="col-md-9">
                        @if($user->roles->count() > 0)
                            @foreach($user->roles as $role)
                                <span class="badge {{ $role->name === 'Super Admin' ? 'bg-danger' : 'bg-primary' }} rounded-pill px-3 py-2 me-1">{{ $role->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">No roles assigned</span>
                        @endif
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-3 fw-bold text-muted">Direct Permissions</div>
                    <div class="col-md-9">
                        @php $directPerms = $user->getDirectPermissions(); @endphp
                        @if($directPerms->count() > 0)
                            @foreach($directPerms as $perm)
                                <span class="badge bg-secondary rounded-pill px-2 py-1 me-1 mb-1">{{ $perm->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">No direct permissions</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
