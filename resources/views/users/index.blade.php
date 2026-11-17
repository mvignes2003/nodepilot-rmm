<x-app-layout>
    <x-slot name="header">
        Users Management
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span>Manage</span>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Users</span>
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <div class="w-100 w-md-auto text-center text-md-start">
                        <h5 class="mb-0 fw-bold">All Users</h5>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                            <a href="{{ route('users.index', ['action' => 'export_csv']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as CSV">
                                <i class="bi bi-filetype-csv text-primary me-1 fs-6"></i> CSV
                            </a>
                            <a href="{{ route('users.index', ['action' => 'export_excel']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as Excel">
                                <i class="bi bi-file-earmark-excel text-success me-1 fs-6"></i> Excel
                            </a>
                            <a href="{{ route('users.index', ['action' => 'export_pdf']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as PDF">
                                <i class="bi bi-file-earmark-pdf text-danger me-1 fs-6"></i> PDF
                            </a>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-end align-items-center gap-2 w-100 w-md-auto">
                        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                            <i class="bi bi-plus-circle me-1"></i> Add User
                        </a>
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

                <table class="table table-custom table-hover w-100" id="usersTable">
                    <thead>
                        <tr>
                            <th style="width: 35px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th style="width: 45px;">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-nowrap" style="width: 105px;">Joined Date</th>
                            <th class="text-end text-nowrap" style="width: 100px;">Actions</th>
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
        $(document).ready(function() {
            $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('users.index') }}",
                autoWidth: false,
                columnDefs: [
                    { width: '35px', targets: 0, orderable: false, searchable: false },
                    { width: '45px', targets: 1 },
                    { width: '105px', targets: 5, className: 'text-nowrap' },
                    { width: '100px', targets: 6, className: 'text-end text-nowrap' }
                ],
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        width: '40px',
                        render: function(data, type, row) {
                            return `
                                <div class="form-check">
                                    <input class="form-check-input row-checkbox" type="checkbox" value="${row.id}">
                                </div>
                            `;
                        }
                    },
                    {
                        data: 'id',
                        name: 'id',
                        width: '50px'
                    },
                    {
                        data: 'name',
                        name: 'name',
                        render: function(data, type, row) {
                            return `<span class="fw-semibold text-dark text-nowrap">${row.name}</span>`;
                        }
                    },
                    {
                        data: 'email',
                        name: 'email',
                        render: function(data, type, row) {
                            return `<span class="text-secondary">${row.email}</span>`;
                        }
                    },
                    {
                        data: 'roles',
                        name: 'roles.name',
                        render: function(data, type, row) {
                            if (!data || data.length === 0) return '<span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1 rounded-pill">User</span>';
                            let badges = data.map(r => {
                                let badgeClass = r.name === 'Super Admin' ? 'bg-danger' : 'bg-primary';
                                return `<span class="badge ${badgeClass} rounded-pill px-2.5 py-1 fw-medium text-nowrap">${r.name}</span>`;
                            }).join('');
                            return `<div class="d-inline-flex flex-wrap align-items-center gap-1 my-1">${badges}</div>`;
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        className: 'text-nowrap',
                        render: function(data, type, row) {
                            if (!data) return '<span class="text-muted">-</span>';
                            if (type === 'display' || type === 'filter') {
                                const d = new Date(data);
                                if (isNaN(d.getTime())) return data;
                                return `<span class="text-nowrap text-secondary">${d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' })}</span>`;
                            }
                            return data;
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end text-nowrap',
                        render: function(data, type, row) {
                            let impersonateBtn = '';
                            if (row.can_be_impersonated) {
                                impersonateBtn = `<a href="/impersonate/take/${data}" class="btn btn-outline-warning" title="Impersonate" style="border-radius: 0 10px 10px 0;"><i class="bi bi-person-lock"></i></a>`;
                            }

                            // Adjust border radius depending on if impersonate button is shown
                            let editBtnStyle = impersonateBtn ? '' : 'border-radius: 0 10px 10px 0;';

                            return `
                                <div class="btn-group btn-group-sm" style="border-radius: 10px; overflow: hidden; box-shadow: none;">
                                    <a href="/users/${data}" class="btn btn-outline-info" title="View" style="border-radius: 10px 0 0 10px;"><i class="bi bi-eye"></i></a>
                                    <a href="/users/${data}/edit" class="btn btn-outline-primary" title="Edit" style="${editBtnStyle} border-left: none; ${impersonateBtn ? 'border-right: none;' : ''}"><i class="bi bi-pencil"></i></a>
                                    ${impersonateBtn}
                                </div>
                            `;
                        }
                    }
                ],
                order: [
                    [1, 'desc']
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search users...",
                    emptyTable: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-people text-primary fs-2"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Users Found</h6>
                            <p class="small text-muted mb-3" style="max-width: 320px; margin: 0 auto;">No team members or administrators have been registered yet.</p>
                            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill">
                                <i class="bi bi-person-plus me-1"></i> Add User
                            </a>
                        </div>
                    `,
                    zeroRecords: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-search text-secondary fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Matching Users Found</h6>
                            <p class="small text-muted mb-0">Try searching with a different name or email address.</p>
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
    </script>
</x-app-layout>