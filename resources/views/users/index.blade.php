<x-app-layout>
    <x-slot name="header">
        Users Management
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-white px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    Users Management
                </div>
            </div>
            
            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">All Users</h5>
                    <div>
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-download me-1"></i> Export
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('users.index', ['action' => 'export_csv']) }}">CSV</a></li>
                                <li><a class="dropdown-item" href="{{ route('users.index', ['action' => 'export_excel']) }}">Excel</a></li>
                                <li><a class="dropdown-item" href="{{ route('users.index', ['action' => 'export_pdf']) }}">PDF</a></li>
                            </ul>
                        </div>
                        <a href="{{ route('users.create') }}" class="btn btn-primary">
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

                <div class="table-responsive">
                    <table class="table table-custom table-hover w-100" id="usersTable">
                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                    </div>
                                </th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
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
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { 
                        data: 'roles', 
                        name: 'roles.name',
                        render: function(data, type, row) {
                            if (!data || data.length === 0) return '<span class="badge bg-secondary">User</span>';
                            return data.map(r => {
                                let badgeClass = r.name === 'Super Admin' ? 'bg-danger' : 'bg-primary';
                                return `<span class="badge ${badgeClass} rounded-pill px-3 py-2">${r.name}</span>`;
                            }).join(' ');
                        }
                    },
                    { data: 'created_at', name: 'created_at' },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end',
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
                order: [[1, 'desc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search users..."
                },
                dom: "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6 d-flex justify-content-end'f>>" +
                     "<'row'<'col-sm-12'tr>>" +
                     "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>"
            });

            // Select All logic
            $('#selectAll').on('change', function() {
                $('.row-checkbox').prop('checked', $(this).prop('checked'));
            });
        });
    </script>
    
    <style>
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0 !important;
            margin-left: 0 !important;
            border: none !important;
        }
        div.dataTables_wrapper div.dataTables_filter input {
            border-radius: 20px;
            padding: 0.375rem 1rem;
            border: 1px solid var(--bs-border-color);
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
        }
        html[data-bs-theme="dark"] div.dataTables_wrapper div.dataTables_filter input {
            border-color: #334155;
            background-color: #0f172a;
        }
    </style>
</x-app-layout>
