<x-app-layout>
    <x-slot name="header">
        Create Permission
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Add New Permission</h5>
                    <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>

                <form method="POST" action="{{ route('permissions.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label">Permission Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="e.g. view_users">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Use snake_case for permission names (e.g., create_users, edit_posts).</div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Create Permission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
