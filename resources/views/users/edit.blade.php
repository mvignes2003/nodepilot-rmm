<x-app-layout>
    <x-slot name="header">
        Edit User
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('users.index') }}" class="text-decoration-none text-secondary">Users</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Edit</span>
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Edit User: {{ $user->name }}</h5>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back to Users
                    </a>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Leave blank to keep current">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary mb-3">Assign Access Roles <span class="text-danger">*</span> <small class="fw-normal text-muted">(Select one or more)</small></label>
                        <div class="row g-3">
                            @foreach($roles as $role)
                                <div class="col-md-6 col-lg-4">
                                    <label class="w-100 h-100 cursor-pointer" for="role_{{ $role->id }}">
                                        <input class="form-check-input d-none role-checkbox" type="checkbox" name="roles[]" id="role_{{ $role->id }}" value="{{ $role->name }}" {{ in_array($role->name, old('roles', $user->roles->pluck('name')->toArray())) ? 'checked' : '' }}>
                                        <div class="card h-100 border-1 shadow-sm role-card transition-all" style="border-radius: 12px; transition: all 0.2s ease;">
                                            <div class="card-body p-3 d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center bg-light text-primary me-3 flex-shrink-0" style="width: 40px; height: 40px;">
                                                    @if(str_contains(strtolower($role->name), 'admin'))
                                                        <i class="bi bi-shield-lock-fill fs-5"></i>
                                                    @elseif(str_contains(strtolower($role->name), 'manager'))
                                                        <i class="bi bi-briefcase-fill fs-5"></i>
                                                    @elseif(str_contains(strtolower($role->name), 'client'))
                                                        <i class="bi bi-person-badge-fill fs-5"></i>
                                                    @else
                                                        <i class="bi bi-person-fill fs-5"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0 fw-bold text-dark">{{ $role->name }}</h6>
                                                    <small class="text-muted" style="font-size: 0.75rem;">
                                                        @if(str_contains(strtolower($role->name), 'admin'))
                                                            Full access & control
                                                        @elseif(str_contains(strtolower($role->name), 'manager'))
                                                            Manage & edit machines
                                                        @elseif(str_contains(strtolower($role->name), 'client'))
                                                            Agent installation only
                                                        @else
                                                            View & basic actions
                                                        @endif
                                                    </small>
                                                </div>
                                                <div class="ms-2 check-indicator text-primary" style="opacity: 0; transform: scale(0.8); transition: all 0.2s ease;">
                                                    <i class="bi bi-check-circle-fill fs-5"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        
                        <style>
                            .role-checkbox:checked + .role-card {
                                border-color: #0d6efd !important;
                                background-color: #f8fbff;
                                box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15) !important;
                            }
                            .role-checkbox:checked + .role-card .check-indicator {
                                opacity: 1 !important;
                                transform: scale(1) !important;
                            }
                            .role-card:hover {
                                border-color: #b6d4fe;
                                transform: translateY(-2px);
                            }
                            .cursor-pointer {
                                cursor: pointer;
                            }
                        </style>
                        @error('roles')
                            <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
