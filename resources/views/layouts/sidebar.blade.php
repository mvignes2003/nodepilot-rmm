<style>
    .sidebar {
        width: 260px;
        background-color: #1e293b; /* Flat dark blue */
        border-right: 1px solid #0f172a;
        transition: width 0.3s ease, transform 0.3s ease;
        z-index: 1040;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    body.sidebar-collapsed .sidebar {
        width: 70px;
    }

    .sidebar-header {
        height: 70px;
        padding: 0 1.5rem;
        border-bottom: 1px solid #334155;
        transition: padding 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    body.sidebar-collapsed .sidebar-header {
        padding: 0;
    }

    .sidebar-header img,
    .sidebar-header .logo-circle {
        transition: all 0.3s ease;
    }

    .sidebar-menu {
        padding: 1rem 0;
    }

    .menu-header {
        padding: 0.75rem 1.5rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        font-weight: 600;
        margin-top: 1rem;
        transition: opacity 0.3s ease;
        white-space: nowrap;
    }
    
    body.sidebar-collapsed .menu-header {
        opacity: 0;
        pointer-events: none;
        height: 0;
        padding: 0;
        margin: 0;
    }

    .menu-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        color: #94a3b8;
        text-decoration: none;
        transition: all 0.2s ease;
        font-weight: 500;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    body.sidebar-collapsed .menu-link {
        justify-content: center;
        padding: 0.75rem 0;
    }

    .menu-text {
        transition: opacity 0.3s ease;
    }

    body.sidebar-collapsed .menu-text {
        opacity: 0;
        display: none;
    }

    .menu-link:hover {
        background-color: rgba(255, 255, 255, 0.05);
        color: #f8fafc;
    }

    .menu-link.active {
        background-color: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        border-left: 3px solid #3b82f6;
        font-weight: 600;
    }

    .menu-icon {
        font-size: 1.25rem;
        margin-right: 1rem;
        width: 24px;
        text-align: center;
        color: #94a3b8;
        transition: margin 0.3s ease;
    }

    body.sidebar-collapsed .menu-icon {
        margin-right: 0;
    }

    .menu-link.active .menu-icon,
    .menu-link:hover .menu-icon {
        color: #ffffff;
    }

    /* Hover Expand when Collapsed (Desktop only) */
    @media (min-width: 992px) {
        body.sidebar-collapsed .sidebar:hover {
            width: 260px;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.5);
        }
        body.sidebar-collapsed .sidebar:hover .sidebar-header {
            padding: 0 1.5rem;
        }
        body.sidebar-collapsed .sidebar:hover .menu-header {
            opacity: 1;
            height: auto;
            padding: 0.75rem 1.5rem;
            margin-top: 1rem;
        }
        body.sidebar-collapsed .sidebar:hover .menu-link {
            justify-content: flex-start;
            padding: 0.75rem 1.5rem;
        }
        body.sidebar-collapsed .sidebar:hover .menu-text {
            display: inline-block;
            opacity: 1;
            animation: fadeInText 0.3s forwards;
        }
        body.sidebar-collapsed .sidebar:hover .menu-icon {
            margin-right: 1rem;
        }
    }

    @keyframes fadeInText {
        0% { opacity: 0; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }

    /* Handle mobile sidebar */
    @media (max-width: 991.98px) {
        .sidebar {
            transform: translateX(-100%);
            width: 260px !important;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.5);
        }
        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }
        .sidebar.show {
            transform: translateX(0) !important;
        }
        .menu-text {
            display: inline-block !important;
            opacity: 1 !important;
        }
        .menu-icon {
            margin-right: 0.75rem !important;
        }
        .sidebar-header {
            padding: 0 1.5rem !important;
        }
        .menu-link {
            margin: 0 0.5rem 0.25rem 0.5rem;
        }
    }
</style>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center w-100 justify-content-center">
            <!-- Emulating the circular white logo from screenshot -->
            <div class="logo-circle bg-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px;">
                <i class="bi bi-cpu-fill text-primary fs-3"></i>
            </div>
        </a>
    </div>

    <div class="sidebar-menu">
        @foreach (config('menu.menu', []) as $group)
            @php
                $showGroup = true;
                if (isset($group['roles']) || isset($group['permissions'])) {
                    $hasRole = isset($group['roles']) ? auth()->user()->hasAnyRole($group['roles']) : false;
                    $hasPermission = false;
                    if (isset($group['permissions'])) {
                        foreach ($group['permissions'] as $perm) {
                            if (auth()->user()->can($perm)) {
                                $hasPermission = true;
                                break;
                            }
                        }
                    }
                    $showGroup = $hasRole || $hasPermission;
                }
            @endphp

            @if ($showGroup)
                <div class="menu-header">{{ $group['header'] }}</div>
                
                @foreach ($group['items'] as $item)
                    @php
                        $showItem = true;
                        if (isset($item['roles']) || isset($item['permissions'])) {
                            $hasRole = isset($item['roles']) ? auth()->user()->hasAnyRole($item['roles']) : false;
                            $hasPermission = false;
                            if (isset($item['permissions'])) {
                                foreach ($item['permissions'] as $perm) {
                                    if (auth()->user()->can($perm)) {
                                        $hasPermission = true;
                                        break;
                                    }
                                }
                            }
                            $showItem = $hasRole || $hasPermission;
                        }
                    @endphp

                    @if ($showItem)
                        @php
                            $url = Route::has($item['route']) ? route($item['route']) : '#';
                            $isActive = isset($item['active']) ? request()->routeIs($item['active']) : request()->routeIs($item['route']);
                        @endphp
                        
                        <a href="{{ $url }}" class="menu-link {{ $isActive ? 'active' : '' }}" title="{{ $item['title'] }}">
                            @if(isset($item['icon']))
                                <i class="bi {{ $item['icon'] }} menu-icon"></i>
                            @endif
                            <span class="menu-text">{{ $item['title'] }}</span>
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>
</aside>
