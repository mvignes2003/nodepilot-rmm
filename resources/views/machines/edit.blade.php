<x-app-layout>
    <x-slot name="header">
        Edit Machine
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('machines.index') }}" class="text-decoration-none text-secondary">Machines</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Edit</span>
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Edit Machine: {{ $machine->machine_name }}</h5>
                    <a href="{{ route('machines.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back to Machines
                    </a>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('machines.update', $machine->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Machine Name <span class="text-danger">*</span></label>
                            <input type="text" name="machine_name" class="form-control @error('machine_name') is-invalid @enderror" value="{{ old('machine_name', $machine->machine_name) }}" required>
                            @error('machine_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">MAC Address <span class="text-danger">*</span></label>
                            <input type="text" name="mac_address" class="form-control @error('mac_address') is-invalid @enderror" value="{{ old('mac_address', $machine->mac_address) }}" required>
                            @error('mac_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">IP Address <span class="text-danger">*</span></label>
                            <input type="text" name="ip_address" class="form-control @error('ip_address') is-invalid @enderror" value="{{ old('ip_address', $machine->ip_address) }}" required>
                            @error('ip_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subnet Mask <span class="text-danger">*</span></label>
                            <input type="text" name="subnet_mask" class="form-control @error('subnet_mask') is-invalid @enderror" value="{{ old('subnet_mask', $machine->subnet_mask) }}" required>
                            @error('subnet_mask')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Broadcast Address <span class="text-danger">*</span></label>
                            <input type="text" name="broadcast_address" class="form-control @error('broadcast_address') is-invalid @enderror" value="{{ old('broadcast_address', $machine->broadcast_address) }}" required>
                            @error('broadcast_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Update Machine
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
