<x-app-layout>
    <x-slot name="header">
        Cluster: {{ $cluster->name }}
    </x-slot>

    <div class="row">
        <div class="col-12">
            <!-- Breadcrumbs -->
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('clusters.index') }}" class="text-decoration-none text-secondary">Clusters</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">{{ $cluster->name }}</span>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="white-card">
                <!-- Cluster Header & Actions -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4 pb-3 border-bottom">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0 fw-bold d-flex align-items-center">
                                <i class="bi bi-diagram-3-fill text-primary me-2"></i> {{ $cluster->name }}
                            </h5>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold">
                                {{ $cluster->machines->count() }} Machine(s)
                            </span>
                        </div>
                        <p class="text-muted small mb-0 mt-1">{{ $cluster->description ?: 'No description provided for this cluster group.' }}</p>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @can('cluster_control')
                            <form action="{{ route('clusters.wake', $cluster->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Send Wake-on-LAN power-on signal to all machines in {{ $cluster->name }}?');">
                                @csrf
                                <button type="submit" class="btn btn-outline-success btn-sm px-3 rounded-pill">
                                    <i class="bi bi-play-fill me-1"></i> Wake Group
                                </button>
                            </form>

                            <form action="{{ route('clusters.restart', $cluster->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Restart all connected machines in {{ $cluster->name }}?');">
                                @csrf
                                <button type="submit" class="btn btn-outline-warning btn-sm px-3 rounded-pill">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Restart All
                                </button>
                            </form>

                            <form action="{{ route('clusters.shutdown', $cluster->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Shutdown all connected machines in {{ $cluster->name }}?');">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill">
                                    <i class="bi bi-power me-1"></i> Shutdown All
                                </button>
                            </form>
                        @endcan

                        @can('cluster_edit')
                            <a href="{{ route('clusters.edit', $cluster->id) }}" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                                <i class="bi bi-pencil me-1"></i> Edit Cluster
                            </a>
                        @endcan

                        <a href="{{ route('clusters.index') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <!-- Stats Summary Row -->
                @php
                    $onlineCount = $cluster->machines->where('status', 'online')->count();
                    $offlineCount = $cluster->machines->where('status', 'offline')->count();
                    $agentLiveCount = $cluster->machines->where('is_agent_connected', true)->count();
                @endphp
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-3 bg-light rounded-3 border d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-pc-display fs-4"></i>
                            </div>
                            <div>
                                <div class="text-secondary small fw-medium">Total Machines</div>
                                <div class="fs-5 fw-bold text-dark">{{ $cluster->machines->count() }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-3 bg-light rounded-3 border d-flex align-items-center">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-check-circle fs-4"></i>
                            </div>
                            <div>
                                <div class="text-secondary small fw-medium">Online (Ping)</div>
                                <div class="fs-5 fw-bold text-success">{{ $onlineCount }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-3 bg-light rounded-3 border d-flex align-items-center">
                            <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-x-circle fs-4"></i>
                            </div>
                            <div>
                                <div class="text-secondary small fw-medium">Offline</div>
                                <div class="fs-5 fw-bold text-danger">{{ $offlineCount }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-3 bg-light rounded-3 border d-flex align-items-center">
                            <div class="rounded-circle bg-info bg-opacity-10 text-info p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-broadcast fs-4"></i>
                            </div>
                            <div>
                                <div class="text-secondary small fw-medium">Agent Connected</div>
                                <div class="fs-5 fw-bold text-info">{{ $agentLiveCount }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assigned Machines Table -->
                <h6 class="fw-bold mb-3 d-flex align-items-center">
                    <i class="bi bi-list-check text-primary me-2"></i> Assigned Machines
                </h6>

                @if($cluster->machines->isEmpty())
                    <div class="text-center py-5 text-secondary">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 64px; height: 64px;">
                            <i class="bi bi-pc-display text-secondary fs-2 opacity-50"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">No Machines Assigned Yet</h6>
                        <p class="small text-muted mb-3" style="max-width: 340px; margin: 0 auto;">Click edit cluster to add client devices to this group.</p>
                        @can('cluster_edit')
                            <a href="{{ route('clusters.edit', $cluster->id) }}" class="btn btn-primary btn-sm px-3 rounded-pill">
                                <i class="bi bi-plus-circle me-1"></i> Assign Machines
                            </a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Machine Name</th>
                                    <th>IP Address</th>
                                    <th>MAC Address</th>
                                    <th>Status</th>
                                    <th>Agent Connection</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cluster->machines as $machine)
                                    <tr>
                                        <td class="fw-semibold">
                                            <a href="{{ route('machines.show', $machine->id) }}" class="text-decoration-none text-dark hover-primary">
                                                {{ $machine->machine_name }}
                                            </a>
                                        </td>
                                        <td><code class="text-primary">{{ $machine->ip_address }}</code></td>
                                        <td><code class="text-muted small">{{ $machine->mac_address }}</code></td>
                                        <td>
                                            @if($machine->status === 'online')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">● ONLINE</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">● OFFLINE</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($machine->is_agent_connected)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                    <i class="bi bi-broadcast me-1"></i> Connected
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1">
                                                    Disconnected
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('machines.show', $machine->id) }}" class="btn btn-outline-info btn-sm px-2" title="View Machine Details" style="border-radius: 8px;">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
