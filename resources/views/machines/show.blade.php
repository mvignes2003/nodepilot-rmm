<x-app-layout>
    <x-slot name="header">
        Machine Details
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('machines.index') }}" class="text-decoration-none text-secondary">Machines</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">{{ $machine->machine_name }}</span>
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Machine Details</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('machines.edit', $machine->id) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('machines.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th style="width: 30%;" class="bg-light">Machine Name</th>
                                <td>{{ $machine->machine_name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">MAC Address</th>
                                <td>{{ $machine->mac_address }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">IP Address</th>
                                <td>{{ $machine->ip_address }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Subnet Mask</th>
                                <td>{{ $machine->subnet_mask }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Broadcast Address</th>
                                <td>{{ $machine->broadcast_address }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status</th>
                                <td>
                                    @if($machine->status === 'online')
                                        <span class="badge bg-success">Online</span>
                                    @else
                                        <span class="badge bg-danger">Offline</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Agent Token</th>
                                <td><code>{{ $machine->agent_token ?? 'Not Generated' }}</code></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Last Heartbeat</th>
                                <td>{{ $machine->last_heartbeat ? $machine->last_heartbeat->diffForHumans() : 'Never' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Added On</th>
                                <td>{{ $machine->created_at->format('M d, Y h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 border-top pt-4">
                    <h6 class="fw-bold mb-3">Actions</h6>
                    <div class="d-flex gap-2">
                        <form action="{{ route('machines.wake', $machine->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-power me-1"></i> Wake Machine (WoL)
                            </button>
                        </form>
                        
                        <form action="{{ route('machines.destroy', $machine->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this machine?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i> Delete Asset
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
