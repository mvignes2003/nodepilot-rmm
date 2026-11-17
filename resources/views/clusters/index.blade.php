<x-app-layout>
    <x-slot name="header">
        Cluster Management
    </x-slot>

    <!-- DataTables CDN -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <style>
        /* Force dropdown to always open downward below the button without flipping */
        .dropdown-menu[data-bs-popper] {
            top: 100% !important;
            bottom: auto !important;
            transform: none !important;
            margin-top: 4px !important;
        }
        .table-responsive {
            overflow-y: visible !important;
        }
        .dataTables_wrapper {
            padding-bottom: 30px;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <!-- Breadcrumbs -->
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span>Manage</span>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Clusters</span>
                </div>
            </div>

            <div class="white-card">
                <!-- Header matching Machines index UI -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <div class="w-100 w-md-auto text-center text-md-start">
                        <h5 class="mb-0 fw-bold">All Clusters</h5>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                            <a href="{{ route('clusters.index', ['action' => 'export_csv']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as CSV">
                                <i class="bi bi-filetype-csv text-primary me-1 fs-6"></i> CSV
                            </a>
                            <a href="{{ route('clusters.index', ['action' => 'export_excel']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as Excel">
                                <i class="bi bi-file-earmark-excel text-success me-1 fs-6"></i> Excel
                            </a>
                            <a href="{{ route('clusters.index', ['action' => 'export_pdf']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as PDF">
                                <i class="bi bi-file-earmark-pdf text-danger me-1 fs-6"></i> PDF
                            </a>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-end align-items-center gap-2 w-100 w-md-auto">
                        @can('cluster_create')
                            <a href="{{ route('clusters.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                <i class="bi bi-plus-circle me-1"></i> Add Cluster
                            </a>
                        @endcan
                    </div>
                </div>

                <!-- Session Alerts -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- DataTables Table -->
                <table class="table table-custom table-hover w-100" id="clustersTable">
                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAllClusters">
                                    </div>
                                </th>
                                <th>Cluster Name</th>
                                <th>Description</th>
                                <th>Assigned Machines</th>
                                <th>Live Health</th>
                                <th>Start Group</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clusters as $cluster)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input cluster-row-checkbox" type="checkbox" value="{{ $cluster->id }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                                                <i class="bi bi-diagram-3-fill fs-5"></i>
                                            </div>
                                            <div class="fw-bold text-dark-emphasis">{{ $cluster->name }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted small">{{ $cluster->description ?: '-' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-medium me-2">
                                                <i class="bi bi-pc-display me-1"></i> {{ $cluster->machines->count() }} {{ Str::plural('Machine', $cluster->machines->count()) }}
                                            </span>
                                            @if($cluster->machines->count() > 0)
                                                <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none view-cluster-machines-btn"
                                                    data-name="{{ $cluster->name }}"
                                                    data-machines="{{ json_encode($cluster->machines) }}"
                                                    title="View Assigned Machines">
                                                    <i class="bi bi-eye text-secondary"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap align-items-center gap-1 small">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                ● {{ $cluster->online_machines_count }} Online
                                            </span>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                ● {{ $cluster->offline_machines_count }} Offline
                                            </span>
                                            <span class="badge {{ $cluster->connected_agents_count > 0 ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-muted border' }} px-2 py-1" title="Connected Agents">
                                                <i class="bi bi-broadcast me-1"></i>{{ $cluster->connected_agents_count }} Agent
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        @can('cluster_control')
                                            <div class="btn-group btn-group-sm">
                                                <form action="{{ route('clusters.wake', $cluster->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Send Wake-on-LAN power-on signal to all {{ $cluster->machines->count() }} machine(s) in {{ $cluster->name }}?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary btn-sm rounded-start fw-medium" title="Send Wake-on-LAN to all machines in this cluster">
                                                        <i class="bi bi-play-fill me-1"></i> Start Group
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle dropdown-toggle-split rounded-end" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                                    <span class="visually-hidden">Toggle Dropdown</span>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                    <li>
                                                        <form action="{{ route('clusters.shutdown', $cluster->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to shutdown all connected machines in {{ $cluster->name }}?');">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item py-2">
                                                                <i class="bi bi-power me-2 text-danger"></i> Shutdown All
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('clusters.restart', $cluster->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to restart all connected machines in {{ $cluster->name }}?');">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item py-2">
                                                                <i class="bi bi-arrow-clockwise me-2 text-warning"></i> Restart All
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        @else
                                            <span class="text-muted small">N/A</span>
                                        @endcan
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center" style="border-radius: 10px; overflow: hidden;">
                                            <a href="{{ route('clusters.show', $cluster->id) }}" class="btn btn-outline-info btn-sm px-2"
                                                title="View Cluster Details"
                                                style="border-radius: 10px 0 0 10px; border-right: none;">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @can('cluster_edit')
                                                @php $hasDelete = auth()->user()->can('cluster_delete'); @endphp
                                                <a href="{{ route('clusters.edit', $cluster->id) }}" class="btn btn-outline-primary btn-sm px-2" title="Edit" style="{{ $hasDelete ? 'border-radius: 0; border-right: none;' : 'border-radius: 0 10px 10px 0;' }}">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endcan
                                            @can('cluster_delete')
                                                <form action="{{ route('clusters.destroy', $cluster->id) }}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Are you sure you want to delete cluster {{ $cluster->name }}? (Machines will not be deleted)');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm px-2" title="Delete" style="border-radius: 0 10px 10px 0;">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
            </div>
        </div>
    </div>

    <!-- View Cluster Machines Modal -->
    <div class="modal fade" id="viewClusterMachinesModal" tabindex="-1" aria-labelledby="viewClusterMachinesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold d-flex align-items-center" id="viewClusterMachinesModalLabel">
                            <i class="bi bi-pc-display text-primary me-2"></i> <span id="vcmClusterName">Cluster Machines</span>
                        </h5>
                        <span class="text-muted small" id="vcmClusterAssetCount">Assigned machines</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Search inside modal -->
                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="vcmSearchInput" placeholder="Filter machines by name, IP, or MAC in this cluster...">
                    </div>

                    <!-- Table of machines -->
                    <div class="table-responsive border rounded-3" style="max-height: 360px; overflow-y: auto;">
                        <table class="table table-custom table-hover table-sm mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Machine Name</th>
                                    <th>IP Address</th>
                                    <th>MAC Address</th>
                                    <th>Status</th>
                                    <th>Agent</th>
                                </tr>
                            </thead>
                            <tbody id="vcmTableBody">
                                <!-- Populated dynamically by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light-subtle">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize DataTables exactly matching Machines index
            $('#clustersTable').DataTable({
                columnDefs: [
                    { orderable: false, targets: [0, 5, 6] }, // Checkbox, Start Group, Actions
                    { searchable: false, targets: [0, 5, 6] }
                ],
                order: [[1, 'asc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search clusters...",
                    emptyTable: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-diagram-3 text-primary fs-2"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Clusters Created Yet</h6>
                            <p class="small text-muted mb-3" style="max-width: 320px; margin: 0 auto;">Group and manage machines together by creating your first cluster group.</p>
                            @can('cluster_create')
                                <a href="{{ route('clusters.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill">
                                    <i class="bi bi-plus-circle me-1"></i> Create Cluster
                                </a>
                            @endcan
                        </div>
                    `,
                    zeroRecords: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-search text-secondary fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Matching Clusters Found</h6>
                            <p class="small text-muted mb-0">Try searching with a different cluster name or description.</p>
                        </div>
                    `
                },
                dom: "<'row mb-3 align-items-center'<'col-12 col-md-6 mb-2 mb-md-0'l><'col-12 col-md-6 d-flex justify-content-md-end'f>>" +
                     "<'table-responsive my-2'tr>" +
                     "<'row mt-3 align-items-center'<'col-12 col-md-5 mb-2 mb-md-0 text-center text-md-start'i><'col-12 col-md-7 d-flex justify-content-center justify-content-md-end'p>>"
            });

            // Select All logic
            $('#selectAllClusters').on('change', function() {
                $('.cluster-row-checkbox').prop('checked', $(this).prop('checked'));
            });

            // View Cluster Machines Modal Logic
            const vcmModalEl = document.getElementById('viewClusterMachinesModal');
            const vcmModal = new bootstrap.Modal(vcmModalEl);
            let currentClusterMachines = [];

            $(document).on('click', '.view-cluster-machines-btn', function(e) {
                e.stopPropagation();
                const clusterName = $(this).attr('data-name');
                currentClusterMachines = JSON.parse($(this).attr('data-machines') || '[]');

                $('#vcmClusterName').text(`${clusterName} - Machines`);
                $('#vcmClusterAssetCount').text(`${currentClusterMachines.length} machine(s) in this cluster group`);
                $('#vcmSearchInput').val('');

                renderVcmTable(currentClusterMachines);
                vcmModal.show();
            });

            $('#vcmSearchInput').on('input', function() {
                const query = $(this).val().toLowerCase().trim();
                const filtered = currentClusterMachines.filter(m => {
                    const name = (m.machine_name || '').toLowerCase();
                    const ip = (m.ip_address || '').toLowerCase();
                    const mac = (m.mac_address || '').toLowerCase();
                    return !query || name.includes(query) || ip.includes(query) || mac.includes(query);
                });
                renderVcmTable(filtered);
            });

            function renderVcmTable(machines) {
                const $tbody = $('#vcmTableBody');
                if (machines.length === 0) {
                    $tbody.html('<tr><td colspan="5" class="text-center text-muted py-3">No matching machines found.</td></tr>');
                    return;
                }

                const rowsHtml = machines.map(m => {
                    const isOnline = m.status === 'online';
                    const statusDot = `<span class="badge bg-${isOnline ? 'success' : 'danger'}-subtle text-${isOnline ? 'success' : 'danger'} border border-${isOnline ? 'success' : 'danger'} rounded-pill px-3 py-1"><span class="me-1">●</span> ${isOnline ? 'ONLINE' : 'OFFLINE'}</span>`;
                    const agentBadge = m.is_agent_connected 
                        ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Connected</span>'
                        : '<span class="badge bg-secondary-subtle text-secondary">Disconnected</span>';

                    return `
                        <tr>
                            <td class="fw-semibold">${m.machine_name || 'Unnamed'}</td>
                            <td><code class="text-primary">${m.ip_address || 'N/A'}</code></td>
                            <td><code class="text-muted small">${m.mac_address || 'N/A'}</code></td>
                            <td>${statusDot}</td>
                            <td>${agentBadge}</td>
                        </tr>
                    `;
                }).join('');

                $tbody.html(rowsHtml);
            }
        });
    </script>
</x-app-layout>
