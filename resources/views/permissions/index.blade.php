<x-app-layout>
    <x-slot name="header">
        Permissions
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-body border px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center text-truncate" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <a href="{{ route('roles.index') }}" class="text-decoration-none text-secondary">Roles</a>
                    <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                    <span class="text-primary">Permissions</span>
                </div>
            </div>

            <div class="white-card">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <div class="w-100 w-md-auto text-center text-md-start">
                        <h5 class="mb-0 fw-bold">Permissions</h5>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                            <a href="{{ route('permissions.index', ['action' => 'export_csv']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as CSV">
                                <i class="bi bi-filetype-csv text-primary me-1 fs-6"></i> CSV
                            </a>
                            <a href="{{ route('permissions.index', ['action' => 'export_excel']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as Excel">
                                <i class="bi bi-file-earmark-excel text-success me-1 fs-6"></i> Excel
                            </a>
                            <a href="{{ route('permissions.index', ['action' => 'export_pdf']) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" title="Export as PDF">
                                <i class="bi bi-file-earmark-pdf text-danger me-1 fs-6"></i> PDF
                            </a>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-end align-items-center gap-2 w-100 w-md-auto">
                        <a href="{{ route('permissions.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                            <i class="bi bi-plus-circle me-1"></i> Add Permission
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

                <table class="table table-custom table-hover w-100" id="permissionsTable">
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th>ID</th>
                            <th>Permission Name</th>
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
        $(document).ready(function() {
            $('#permissionsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('permissions.index') }}",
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
                            return `<span class="badge bg-secondary rounded-pill px-3 py-2">${data}</span>`;
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end',
                        render: function(data, type, row) {
                            return `
                                <div class="d-inline-flex align-items-center" style="border-radius: 10px; overflow: hidden;">
                                    <a href="/permissions/${data}" class="btn btn-outline-info btn-sm px-2" title="View" style="border-radius: 10px 0 0 10px; border-right: none;"><i class="bi bi-eye"></i></a>
                                    <a href="/permissions/${data}/edit" class="btn btn-outline-primary btn-sm px-2" title="Edit" style="border-radius: 0; border-right: none;"><i class="bi bi-pencil"></i></a>
                                    <form action="/permissions/${data}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2" title="Delete" style="border-radius: 0 10px 10px 0;"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            `;
                        }
                    }
                ],
                order: [[1, 'asc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search permissions...",
                    emptyTable: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-key text-primary fs-2"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Permissions Found</h6>
                            <p class="small text-muted mb-3" style="max-width: 320px; margin: 0 auto;">Granular system capabilities and access rules will appear here.</p>
                            <a href="{{ route('permissions.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill">
                                <i class="bi bi-plus-circle me-1"></i> Add Permission
                            </a>
                        </div>
                    `,
                    zeroRecords: `
                        <div class="text-center py-5 text-secondary">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-search text-secondary fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Matching Permissions Found</h6>
                            <p class="small text-muted mb-0">Try searching with a different permission keyword.</p>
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
