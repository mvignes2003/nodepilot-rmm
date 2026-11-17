<x-app-layout>
    <x-slot name="header">
        Profile Settings
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Account</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Profile Settings</span>
                </div>
            </div>

            <!-- Update Profile Information -->
            <div class="white-card mb-4">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Update Password -->
            <div class="white-card mb-4">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Delete Account -->
            <div class="white-card border-danger">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
