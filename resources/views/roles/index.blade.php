<x-app-layout>
    <x-slot name="header">
        Roles & Permissions
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-white px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    Roles & Permissions
                </div>
            </div>
            
            <div class="white-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Roles</h5>
                    <div>
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-download me-1"></i> Export
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('roles.index', ['action' => 'export_csv']) }}">CSV</a></li>
                                <li><a class="dropdown-item" href="{{ route('roles.index', ['action' => 'export_excel']) }}">Excel</a></li>
                                <li><a class="dropdown-item" href="{{ route('roles.index', ['action' => 'export_pdf']) }}">PDF</a></li>
                            </ul>
                        </div>
                        <a href="{{ route('roles.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Add Role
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
                    <table class="table table-custom table-hover w-100" id="rolesTable">
                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                    </div>
                                </th>
                                <th>ID</th>
                                <th>Role Name</th>
                                <th>Permissions</th>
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
            $('#rolesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('roles.index') }}",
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
                    { 
                        data: 'name', 
                        name: 'name',
                        render: function(data, type, row) {
                            let badgeClass = data === 'Super Admin' ? 'bg-danger' : 'bg-primary';
                            return `<span class="badge ${badgeClass} rounded-pill px-3 py-2">${data}</span>`;
                        }
                    },
                    { 
                        data: 'permissions', 
                        name: 'permissions.name',
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row) {
                            if (!data || data.length === 0) return '<span class="text-muted">None</span>';
                            
                            // If there are many permissions, show a few and a "+X more" badge
                            if (data.length > 5) {
                                let shown = data.slice(0, 5).map(p => `<span class="badge bg-secondary rounded-pill me-1 mb-1">${p.name}</span>`).join('');
                                return shown + `<span class="badge bg-dark rounded-pill mb-1">+${data.length - 5} more</span>`;
                            }
                            
                            return data.map(p => `<span class="badge bg-secondary rounded-pill me-1 mb-1">${p.name}</span>`).join('');
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end',
                        render: function(data, type, row) {
                            let deleteBtn = row.name !== 'Super Admin' ? 
                                `<form action="/roles/${data}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>` : '';
                                
                            return `
                                <div class="btn-group btn-group-sm">
                                    <a href="/roles/${data}" class="btn btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="/roles/${data}/edit" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                    ${deleteBtn}
                                </div>
                            `;
                        }
                    }
                ],
                order: [[1, 'asc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search roles..."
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
