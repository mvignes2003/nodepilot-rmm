<x-app-layout>
    <x-slot name="header">
        Create Role
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-white px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('roles.index') }}" class="text-decoration-none text-secondary">Roles & Permissions</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    Create
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Add New Role</h5>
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

                <form method="POST" action="{{ route('roles.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="e.g. Manager">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block mb-3">Assign Permissions</label>
                        
                        <div class="row g-3">
                            @foreach($permissions as $group => $perms)
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-check position-relative border rounded p-2 ps-3 h-100" style="border-color: var(--bs-border-color) !important;">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perms->first()->name ?? '' }}" id="perm_{{ $perms->first()->id ?? '' }}">
                                        <label class="form-check-label w-100 text-break stretched-link" for="perm_{{ $perms->first()->id ?? '' }}">
                                            {{ $perms->first()->name ?? '' }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('permissions')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Create Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
