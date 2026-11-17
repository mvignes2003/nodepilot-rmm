<x-app-layout>
    <x-slot name="header">
        Machine Management
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span>Manage</span>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Machines</span>
                </div>
            </div>
            
            <div class="white-card">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <div class="w-100 w-md-auto text-center text-md-start">
                        <h5 class="mb-0 fw-bold">All Machines</h5>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                            <a href="{{ route('machines.index', ['action' => 'export_csv']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as CSV">
                                <i class="bi bi-filetype-csv text-primary me-1 fs-6"></i> CSV
                            </a>
                            <a href="{{ route('machines.index', ['action' => 'export_excel']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as Excel">
                                <i class="bi bi-file-earmark-excel text-success me-1 fs-6"></i> Excel
                            </a>
                            <a href="{{ route('machines.index', ['action' => 'export_pdf']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as PDF">
                                <i class="bi bi-file-earmark-pdf text-danger me-1 fs-6"></i> PDF
                            </a>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-end align-items-center gap-2 w-100 w-md-auto flex-wrap">
                        <a href="{{ route('agent.download') }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center">
                            <i class="bi bi-download me-1"></i> Download Agent Service
                        </a>
                        @can('machine_create')
                            <a href="{{ route('machines.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                <i class="bi bi-plus-circle me-1"></i> Add Machine
                            </a>
                        @endcan
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <table class="table table-custom table-hover w-100" id="machinesTable">
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th>Machine Name</th>
                            <th>IP & MAC Credentials</th>
                             <th>Status</th>
                            <th>Wake</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- DataTables CDN -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        const canControl = @json(auth()->user()->can('machine_control'));
        const canEdit = @json(auth()->user()->can('machine_edit'));
        const canDelete = @json(auth()->user()->can('machine_delete'));

        $(document).ready(function() {
            $('#machinesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('machines.index') }}",
                columns: [
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <div class="form-check">
                                    <input class="form-check-input row-checkbox" type="checkbox" value="${row.id}">
                                </div>
                            `;
                        }
                    },
                    { 
                        data: 'machine_name', 
                        name: 'machine_name',
                        render: function(data, type, row) {
                            let agentText = 'Not Installed';
                            let agentDotColor = 'secondary';
                            if (row.agent_token) {
                                if (row.is_agent_connected) {
                                    agentText = 'Connected';
                                    agentDotColor = 'success';
                                } else {
                                    agentText = 'Disconnected';
                                    agentDotColor = 'danger';
                                }
                            }
                            return `
                                <div class='fw-bold'>${data}</div>
                                <div class='text-muted small'><span class='text-${agentDotColor}'>●</span> Agent: ${agentText}</div>
                            `;
                        }
                    },
                    { 
                        data: 'ip_address', 
                        name: 'ip_address',
                        render: function(data, type, row) {
                            return `
                                <div class='small text-muted'>IP: ${row.ip_address}</div>
                                <div class='small text-muted'>MAC: ${row.mac_address}</div>
                            `;
                        }
                    },
                    { 
                        data: 'status', 
                        name: 'status',
                        render: function(data, type, row) {
                            let statusColor = data === 'online' ? 'success' : 'danger';
                            return `<span class='badge bg-${statusColor}-subtle text-${statusColor} border border-${statusColor} rounded-pill px-3 py-1'><span class='text-${statusColor} me-1'>●</span> ${data.toUpperCase()}</span>`;
                        }
                    },
                    {
                        data: 'id',
                        name: 'wake',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (!canControl) {
                                return '<span class="text-muted small">N/A</span>';
                            }
                            
                            let wakeUrl = `/machines/${data}/wake`;
                            let restartUrl = `/machines/${data}/restart`;
                            let shutdownUrl = `/machines/${data}/shutdown`;
                            let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                            return `
                                <div class="btn-group btn-group-sm">
                                    <form action="${wakeUrl}" method="POST" class="d-inline">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <button type="submit" class="btn btn-primary btn-sm rounded-start fw-medium"><i class="bi bi-play-fill me-1"></i> Wake</button>
                                    </form>
                                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle dropdown-toggle-split rounded-end" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                        <span class="visually-hidden">Toggle Dropdown</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li>
                                            <button type="button" class="dropdown-item py-2" onclick="openScreenMirrorModal(${data}, '${row.machine_name}', '${row.ip_address}')">
                                                <i class="bi bi-display me-2 text-primary"></i> Mirror Screen
                                            </button>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="${shutdownUrl}" method="POST" class="d-inline">
                                                <input type="hidden" name="_token" value="${csrfToken}">
                                                <button type="submit" class="dropdown-item py-2"><i class="bi bi-power me-2 text-danger"></i> Shutdown</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="${restartUrl}" method="POST" class="d-inline">
                                                <input type="hidden" name="_token" value="${csrfToken}">
                                                <button type="submit" class="dropdown-item py-2"><i class="bi bi-arrow-clockwise me-2 text-warning"></i> Restart</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            `;
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end',
                        render: function(data, type, row) {
                            let editUrl = `/machines/${data}/edit`;
                            let viewUrl = `/machines/${data}`;
                            let deleteUrl = `/machines/${data}`;
                            let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                            
                            let viewRadius = (!canEdit && !canDelete) ? 'border-radius: 10px;' : 'border-radius: 10px 0 0 10px; border-right: none;';
                            let editRadius = canDelete ? 'border-radius: 0; border-right: none;' : 'border-radius: 0 10px 10px 0;';
                            
                            let buttons = `<div class="d-inline-flex align-items-center" style="border-radius: 10px; overflow: hidden;">
                                <a href="${viewUrl}" class="btn btn-outline-info btn-sm px-2" title="View" style="${viewRadius}"><i class="bi bi-eye"></i></a>`;
                            
                            if (canEdit) {
                                buttons += `<a href="${editUrl}" class="btn btn-outline-primary btn-sm px-2" title="Edit" style="${editRadius}"><i class="bi bi-pencil"></i></a>`;
                            }
                            
                            if (canDelete) {
                                buttons += `<form action="${deleteUrl}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Are you sure you want to delete this machine?');">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-2" title="Delete" style="border-radius: 0 10px 10px 0;"><i class="bi bi-trash"></i></button>
                                </form>`;
                            }
                            
                            buttons += `</div>`;
                            return buttons;
                        }
                    }
                ],
                order: [[1, 'asc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search machines...",
                    emptyTable: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-pc-display text-primary fs-2"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Machines Added Yet</h6>
                            <p class="small text-muted mb-3" style="max-width: 320px; margin: 0 auto;">No client devices have been registered. Click Add Machine or download the agent service to get started.</p>
                            <a href="{{ route('machines.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill">
                                <i class="bi bi-plus-circle me-1"></i> Add Machine
                            </a>
                        </div>
                    `,
                    zeroRecords: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-search text-secondary fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Matching Machines Found</h6>
                            <p class="small text-muted mb-0">Try adjusting your search terms, IP address, or MAC address.</p>
                        </div>
                    `
                },
                dom: "<'row mb-3 align-items-center'<'col-12 col-md-6 mb-2 mb-md-0'l><'col-12 col-md-6 d-flex justify-content-md-end'f>>" +
                     "<'table-responsive my-2'tr>" +
                     "<'row mt-3 align-items-center'<'col-12 col-md-5 mb-2 mb-md-0 text-center text-md-start'i><'col-12 col-md-7 d-flex justify-content-center justify-content-md-end'p>>"
            });

            // Select All logic
            $('#selectAll').on('change', function() {
                $('.row-checkbox').prop('checked', $(this).prop('checked'));
            });
        });

        let currentMirrorMachineId = null;
        let mirrorPollInterval = null;
        let isMirrorPaused = false;
        let mirrorSessionStartTime = null;

        function openScreenMirrorModal(machineId, machineName, ipAddress) {
            currentMirrorMachineId = machineId;
            mirrorSessionStartTime = Date.now(); // Record when the session started
            
            $('#mirrorMachineName').text(`${machineName} (${ipAddress})`);
            $('#mirrorImage').hide();
            $('#mirrorSpinner .spinner-border').show();
            $('#mirrorSpinner h6').text('Requesting screenshot...');
            $('#mirrorSpinner').show();
            
            isMirrorPaused = false;
            $('#pauseMirrorBtn').html('<i class="bi bi-pause-fill fw-bold me-1"></i> Pause Mirroring');

            let mirrorModal = new bootstrap.Modal(document.getElementById('screenMirrorModal'));
            mirrorModal.show();

            requestAndFetchScreenshot();
        }

        function requestAndFetchScreenshot() {
            if (!currentMirrorMachineId || isMirrorPaused) return;

            let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // Reset state
            $('#mirrorSpinner h6').text('Connecting to agent...');
            $('#mirrorSpinner').show();
            $('#mirrorImage').hide();

            $.ajax({
                url: `/machines/${currentMirrorMachineId}/screenshot`,
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                success: function(res) {
                    $('#mirrorSpinner h6').text('Waiting for screenshot response...');
                    let tries = 0;
                    if (mirrorPollInterval) clearInterval(mirrorPollInterval);

                    mirrorPollInterval = setInterval(function() {
                        if (isMirrorPaused) return;
                        tries++;
                        $.ajax({
                            url: `/machines/${currentMirrorMachineId}/screenshot/latest`,
                            type: 'GET',
                            data: { after: mirrorSessionStartTime },
                            success: function(data) {
                                if (data.success && data.image) {
                                    $('#mirrorImage').attr('src', 'data:image/jpeg;base64,' + data.image).show();
                                    $('#mirrorSpinner').hide();
                                    
                                    clearInterval(mirrorPollInterval);
                                    
                                    // Update the session start time so the next fetch waits for an even newer screenshot
                                    mirrorSessionStartTime = Date.now();
                                    
                                    // Schedule the next frame based on refresh rate
                                    if (!isMirrorPaused) {
                                        let rate = parseInt($('#refreshRateSelect').val()) * 1000;
                                        setTimeout(requestAndFetchScreenshot, rate);
                                    }
                                }
                            }
                        });

                        // Increase timeout to 30 seconds (15 tries * 2s) to account for agent's 10s sleep interval
                        if (tries > 15) {
                            clearInterval(mirrorPollInterval);
                            if (!$('#mirrorImage').is(':visible')) {
                                $('#mirrorSpinner .spinner-border').hide();
                                $('#mirrorSpinner h6').html('<i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Timeout waiting for agent response.');
                            }
                        }
                    }, 2000);
                },
                error: function(err) {
                    $('#mirrorSpinner .spinner-border').hide();
                    let errMsg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Failed to request screenshot. Machine might be offline.';
                    $('#mirrorSpinner h6').html(`<i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>${errMsg}`);
                }
            });
        }

        function refreshMirrorScreen() {
            if (mirrorPollInterval) clearInterval(mirrorPollInterval);
            $('#mirrorSpinner').show();
            requestAndFetchScreenshot();
        }
        
        function togglePauseMirror() {
            isMirrorPaused = !isMirrorPaused;
            if (isMirrorPaused) {
                $('#pauseMirrorBtn').html('<i class="bi bi-play-fill fw-bold me-1"></i> Resume Mirroring');
                if (mirrorPollInterval) clearInterval(mirrorPollInterval);
            } else {
                $('#pauseMirrorBtn').html('<i class="bi bi-pause-fill fw-bold me-1"></i> Pause Mirroring');
                requestAndFetchScreenshot();
            }
        }

        function closeScreenMirror() {
            if (mirrorPollInterval) clearInterval(mirrorPollInterval);
            currentMirrorMachineId = null;
            isMirrorPaused = true;
        }
        
        $('#refreshRateSelect').on('change', function() {
            if (!isMirrorPaused) {
                if (mirrorPollInterval) clearInterval(mirrorPollInterval);
                requestAndFetchScreenshot();
            }
        });
    </script>

    <!-- Screen Mirror Modal -->
    <div class="modal fade" id="screenMirrorModal" tabindex="-1" aria-labelledby="screenMirrorModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom-0 py-3 bg-white">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="screenMirrorModalLabel" style="font-size: 1.1rem;">
                        <i class="bi bi-display text-primary me-2" style="font-size: 1.3rem;"></i> 
                        Live Screen Mirror: <span id="mirrorMachineName" class="ms-1"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeScreenMirror()"></button>
                </div>
                
                <div class="modal-body text-center p-0" style="min-height: 550px; display: flex; align-items: center; justify-content: center; position: relative; background-color: #121826; background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px); background-size: 40px 40px;">
                    <div id="mirrorSpinner" class="text-white text-center p-4 rounded" style="background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
                        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
                        <h6 class="fw-medium mb-0">Connecting to agent...</h6>
                    </div>
                    <img id="mirrorImage" src="" alt="Screen Mirroring" class="img-fluid shadow-lg" style="display: none; max-height: 70vh; object-fit: contain; border-radius: 8px;" />
                </div>
                
                <div class="modal-footer d-flex justify-content-between align-items-center py-3 px-4 bg-white border-top">
                    <!-- Left Controls -->
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light border btn-sm text-secondary fw-semibold px-3 py-2 d-flex align-items-center" id="pauseMirrorBtn" onclick="togglePauseMirror()">
                            <i class="bi bi-pause-fill fw-bold me-1"></i> Pause Mirroring
                        </button>
                        <button type="button" class="btn btn-light border btn-sm text-secondary fw-semibold px-3 py-2 d-flex align-items-center" onclick="refreshMirrorScreen()">
                            <i class="bi bi-arrow-repeat fw-bold me-1"></i> Refresh Now
                        </button>
                    </div>
                    
                    <!-- Center Status -->
                    <div class="fw-semibold text-secondary" style="font-size: 0.95rem;">
                        Live Streaming
                    </div>
                    
                    <!-- Right Controls -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-secondary small fw-medium">Zoom:</span>
                            <button class="btn btn-light border btn-sm px-2 text-secondary"><i class="bi bi-zoom-in"></i></button>
                            <span class="text-secondary small fw-medium ms-1">Fit:</span>
                            <button class="btn btn-light border btn-sm px-2 text-secondary"><i class="bi bi-arrows-fullscreen"></i></button>
                        </div>
                        
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-secondary small fw-medium text-nowrap">Refresh Rate:</span>
                            <select id="refreshRateSelect" class="form-select form-select-sm fw-medium text-secondary" style="width: auto; padding-right: 2rem;">
                                <option value="1">1 Second</option>
                                <option value="2" selected>2 Second</option>
                                <option value="5">5 Second</option>
                                <option value="10">10 Second</option>
                            </select>
                        </div>
                        
                        <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2 fw-semibold ms-2" data-bs-dismiss="modal" onclick="closeScreenMirror()">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
