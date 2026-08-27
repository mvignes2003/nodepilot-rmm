<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'NodePilot RMM') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background-color: var(--bs-body-bg);
            margin: 0;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html[data-bs-theme="light"] body {
            background-color: #f4f6f9;
        }

        html[data-bs-theme="dark"] body {
            background-color: #0f172a;
        }

        /* Layout Structure */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        .main-content {
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }
        
        /* Sidebar Collapsed State */
        body.sidebar-collapsed .main-content {
            margin-left: 70px;
        }
        
        .page-content {
            padding: 1.5rem;
            flex-grow: 1;
        }

        /* Reusable Card Style */
        .white-card {
            background-color: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        html[data-bs-theme="light"] .white-card {
            background-color: #ffffff;
            border-color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .white-card {
            background-color: #1e293b;
            border-color: #334155;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        }

        /* Global Table Styles */
        .table-custom th {
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: var(--bs-secondary-color);
            border-bottom: 2px solid var(--bs-border-color);
            padding: 1rem;
        }
        .table-custom td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--bs-border-color);
        }
        .table-custom tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
        html[data-bs-theme="dark"] .table-custom tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        html[data-bs-theme="light"] .white-card {
            background-color: #ffffff;
            border-color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .white-card {
            background-color: #1e293b;
            border-color: #334155;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        }

        /* Install Modal Styles */
        .install-modal-icon {
            font-size: 3rem;
            color: #2cb6ed;
            width: 80px;
            height: 80px;
            border: 3px solid #2cb6ed;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem auto;
        }
        .install-modal-title {
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 1rem;
        }
        .install-modal-text {
            color: #6b7280;
            font-size: 1rem;
            margin-bottom: 2rem;
            line-height: 1.5;
        }
        .btn-install-ok {
            background-color: #818cf8;
            color: white;
            border: 4px solid #e0e7ff;
            border-radius: 0.375rem;
            padding: 0.4rem 2rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-install-ok:hover {
            background-color: #6366f1;
            color: white;
        }
        html[data-bs-theme="dark"] .btn-install-ok {
            border-color: #4338ca;
        }

        /* Global DataTables Controls & Responsiveness */
        .table-responsive {
            width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0 !important;
            margin-left: 0 !important;
            border: none !important;
        }
        
        div.dataTables_wrapper div.dataTables_length select {
            border-radius: 8px;
            padding: 0.25rem 1.75rem 0.25rem 0.6rem;
            border: 1px solid var(--bs-border-color);
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            font-size: 0.875rem;
        }
        
        div.dataTables_wrapper div.dataTables_filter input {
            border-radius: 20px;
            padding: 0.35rem 0.85rem;
            border: 1px solid var(--bs-border-color);
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        div.dataTables_wrapper div.dataTables_filter input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        html[data-bs-theme="dark"] div.dataTables_wrapper div.dataTables_filter input,
        html[data-bs-theme="dark"] div.dataTables_wrapper div.dataTables_length select {
            border-color: #334155;
            background-color: #0f172a;
            color: #f1f5f9;
        }

        @media (max-width: 991.98px) {
            body {
                overflow-x: hidden;
            }
            .wrapper {
                overflow-x: hidden;
            }
            .main-content {
                margin-left: 0 !important;
                max-width: 100vw;
                overflow-x: hidden;
            }
            .page-content {
                padding: 1rem 0.75rem !important;
                max-width: 100%;
            }
            .white-card {
                padding: 1rem !important;
                overflow: hidden;
            }
        }

        @media (max-width: 767.98px) {
            div.dataTables_wrapper div.dataTables_length {
                text-align: left !important;
                margin-bottom: 0.5rem;
            }
            div.dataTables_wrapper div.dataTables_filter {
                text-align: left !important;
                margin-bottom: 0.75rem;
                display: flex !important;
                justify-content: flex-start !important;
                width: 100%;
            }
            div.dataTables_wrapper div.dataTables_filter label {
                width: 100%;
                display: block;
            }
            div.dataTables_wrapper div.dataTables_filter input {
                width: 100% !important;
                margin-left: 0 !important;
            }
            div.dataTables_wrapper div.dataTables_info,
            div.dataTables_wrapper div.dataTables_paginate {
                text-align: center !important;
                justify-content: center !important;
                display: flex;
                margin-top: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <script>
        // Apply theme early to HTML element to prevent flash
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
        
        // Apply saved sidebar state
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            @include('layouts.navbar')

            <!-- Page Content -->
            <main class="page-content container-fluid">
                {{ $slot }}
            </main>
            
            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </div>

    <!-- Install App Modal -->
    <div class="modal fade" id="installAppModal" tabindex="-1" aria-labelledby="installAppModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 450px;">
            <div class="modal-content border-0 shadow-lg rounded-3 text-center p-4">
                <div class="modal-body p-2">
                    <div class="install-modal-icon">
                        <i class="bi bi-info-lg"></i>
                    </div>
                    <h3 class="install-modal-title" id="installAppModalLabel">Install App</h3>
                    <p class="install-modal-text">
                        Look for the <strong>install icon</strong> <i class="bi bi-download"></i> in your browser address bar,<br>
                        or click the browser menu (&#8942;) and select <strong>"Install NodePilot"</strong>.
                    </p>
                    <button type="button" class="btn btn-install-ok px-4" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
