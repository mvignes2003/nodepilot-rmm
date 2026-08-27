<x-app-layout>
    <x-slot name="header">
        Edit Cluster
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <!-- Breadcrumbs -->
            <div class="d-flex align-items-center mb-4">
                <div class="bg-white px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('clusters.index') }}" class="text-decoration-none text-secondary">Cluster Management</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Edit</span>
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <div>
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="bi bi-pencil-square text-primary me-2"></i> Edit Cluster: {{ $cluster->name }}
                        </h5>
                        <p class="text-muted small mb-0 mt-1">Modify cluster group details and associated machines</p>
                    </div>
                    <a href="{{ route('clusters.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back to Clusters
                    </a>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('clusters.update', $cluster->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-4 mb-4">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Cluster Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $cluster->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" rows="2" class="form-control @error('description') is-invalid @enderror">{{ old('description', $cluster->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0">Select Associated Machines</label>
                                <span class="text-muted small" id="selectedCount">0 machine(s) selected</span>
                            </div>

                            @error('machine_ids')
                                <div class="text-danger small mb-2">{{ $message }}</div>
                            @enderror

                            <!-- Search & Filter Controls -->
                            <div class="row g-2 mb-2">
                                <div class="col-md-8">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" class="form-control" id="machineSearchInput" placeholder="Search by name, IP, or MAC...">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select form-select-sm" id="machineStatusFilter">
                                        <option value="all">All Statuses</option>
                                        <option value="online">Online Only</option>
                                        <option value="offline">Offline Only</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Machine List Table -->
                            <div class="border rounded-3 overflow-hidden" style="max-height: 320px; overflow-y: auto;">
                                <table class="table table-custom table-hover table-sm mb-0" id="machinesSelectionTable">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th style="width: 40px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                                                </div>
                                            </th>
                                            <th>Machine Name</th>
                                            <th>IP Address</th>
                                            <th>MAC Address</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $selectedIds = old('machine_ids', $cluster->machines->pluck('id')->toArray());
                                        @endphp
                                        @forelse($machines as $machine)
                                            <tr class="machine-row" data-name="{{ strtolower($machine->machine_name) }}" data-ip="{{ strtolower($machine->ip_address ?? '') }}" data-mac="{{ strtolower($machine->mac_address ?? '') }}" data-status="{{ $machine->status }}">
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input machine-checkbox" type="checkbox" name="machine_ids[]" value="{{ $machine->id }}" {{ in_array($machine->id, $selectedIds) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold">{{ $machine->machine_name }}</span>
                                                    @if($machine->is_agent_connected)
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle ms-1" style="font-size: 0.65rem;">Agent</span>
                                                    @endif
                                                </td>
                                                <td><code class="text-primary">{{ $machine->ip_address ?: 'N/A' }}</code></td>
                                                <td><code class="text-muted small">{{ $machine->mac_address ?: 'N/A' }}</code></td>
                                                <td>
                                                    <span class="text-{{ $machine->status === 'online' ? 'success' : 'danger' }} fw-medium">
                                                        ● {{ ucfirst($machine->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">No machines registered in system yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <a href="{{ route('clusters.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Update Cluster Group
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('machineSearchInput');
            const statusFilter = document.getElementById('machineStatusFilter');
            const selectAll = document.getElementById('selectAllCheckbox');
            const checkboxes = document.querySelectorAll('.machine-checkbox');
            const selectedCount = document.getElementById('selectedCount');

            function updateCount() {
                const count = document.querySelectorAll('.machine-checkbox:checked').length;
                selectedCount.innerText = `${count} machine(s) selected`;
            }

            checkboxes.forEach(cb => cb.addEventListener('change', updateCount));
            updateCount();

            function filterRows() {
                const query = (searchInput.value || '').toLowerCase().trim();
                const status = statusFilter.value;
                const rows = document.querySelectorAll('#machinesSelectionTable tbody tr.machine-row');

                rows.forEach(row => {
                    const name = row.getAttribute('data-name') || '';
                    const ip = row.getAttribute('data-ip') || '';
                    const mac = row.getAttribute('data-mac') || '';
                    const rowStatus = row.getAttribute('data-status') || '';

                    const matchesQuery = !query || name.includes(query) || ip.includes(query) || mac.includes(query);
                    const matchesStatus = status === 'all' || rowStatus === status;

                    row.style.display = (matchesQuery && matchesStatus) ? '' : 'none';
                });
            }

            if (searchInput) searchInput.addEventListener('input', filterRows);
            if (statusFilter) statusFilter.addEventListener('change', filterRows);

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    const visibleCheckboxes = document.querySelectorAll('#machinesSelectionTable tbody tr.machine-row:not([style*="display: none"]) .machine-checkbox');
                    visibleCheckboxes.forEach(cb => {
                        cb.checked = selectAll.checked;
                    });
                    updateCount();
                });
            }
        });
    </script>
</x-app-layout>
