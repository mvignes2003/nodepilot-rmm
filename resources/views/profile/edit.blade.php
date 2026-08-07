<x-app-layout>
    <x-slot name="header">
        Profile Settings
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8 col-xl-6 mx-auto">
            
            <!-- Update Profile Information -->
            <div class="white-card mb-4">
                <div class="card-body p-4">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="white-card mb-4">
                <div class="card-body p-4">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="white-card border-danger">
                <div class="card-body p-4">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
