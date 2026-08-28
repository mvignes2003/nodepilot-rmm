<style>
    .navbar-custom {
        background-color: var(--bs-body-bg);
        border-bottom: 1px solid var(--bs-border-color);
        padding: 0 1.5rem;
        height: 70px;
        z-index: 1030;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    html[data-bs-theme="light"] .navbar-custom {
        background-color: #ffffff;
        border-bottom-color: #e2e8f0;
    }

    html[data-bs-theme="dark"] .navbar-custom {
        background-color: #1e293b;
        border-bottom-color: #334155;
    }

    .btn-icon {
        color: #64748b;
        background: transparent;
        border: none;
        padding: 0.5rem;
        border-radius: 0.5rem;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-icon:hover {
        background-color: rgba(0,0,0,0.05);
        color: var(--bs-heading-color);
    }

    html[data-bs-theme="dark"] .btn-icon:hover {
        background-color: rgba(255,255,255,0.1);
    }

    .date-text {
        color: var(--bs-secondary-color);
        font-size: 0.875rem;
        font-weight: 500;
        margin: 0 1rem;
    }

    .user-profile-toggle {
        display: flex;
        align-items: center;
        padding: 0.25rem;
        border-radius: 0.5rem;
        transition: background-color 0.2s;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }

    .user-profile-toggle:hover {
        background-color: rgba(0,0,0,0.02);
    }
    
    html[data-bs-theme="dark"] .user-profile-toggle:hover {
        background-color: rgba(255,255,255,0.05);
    }

    .avatar-circle {
        background-color: #2563eb;
        color: #ffffff;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1rem;
        margin-right: 0.75rem;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        margin-right: 0.5rem;
    }

    .user-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--bs-heading-color);
        line-height: 1.2;
    }

    .user-role {
        font-size: 0.75rem;
        color: var(--bs-secondary-color);
        line-height: 1.2;
        margin-top: 0.1rem;
    }

    .dropdown-menu-custom {
        background-color: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        padding: 0.5rem;
        margin-top: 0.5rem;
    }

    html[data-bs-theme="dark"] .dropdown-menu-custom {
        background-color: #1e293b;
        border-color: #334155;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
    }

    .dropdown-menu-custom .dropdown-item {
        border-radius: 0.25rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--bs-body-color);
    }

    .dropdown-menu-custom .dropdown-item:hover {
        background-color: rgba(0,0,0,0.05);
        color: var(--bs-heading-color);
    }

    html[data-bs-theme="dark"] .dropdown-menu-custom .dropdown-item:hover {
        background-color: rgba(255,255,255,0.1);
    }
</style>

<nav class="navbar navbar-custom sticky-top d-flex justify-content-between align-items-center flex-nowrap px-2 px-sm-3">
    <div class="d-flex align-items-center flex-nowrap me-2 flex-grow-1" style="min-width: 0;">
        <button class="btn-icon d-lg-none me-2 p-1" id="openSidebar" style="flex-shrink: 0;">
            <i class="bi bi-list fs-5"></i>
        </button>
        <button class="btn-icon d-none d-lg-flex me-3" id="toggleSidebarDesktop">
            <i class="bi bi-list fs-5 text-primary"></i>
        </button>
        <h6 class="mb-0 fw-semibold" style="color: var(--bs-heading-color); font-size: 0.95rem; white-space: nowrap;">{{ $header ?? '' }}</h6>
    </div>

    <div class="d-flex align-items-center flex-nowrap ms-auto gap-1 gap-sm-2 flex-shrink-0">
        <button class="btn-icon rounded-circle bg-light border" id="themeToggle" style="width:32px; height:32px; flex-shrink: 0;" title="Toggle Light/Dark Theme">
            <i class="bi bi-moon"></i>
        </button>
        
        <span class="date-text d-none d-xl-block ms-1">{{ now()->format('l, F j, Y') }}</span>

        @impersonating($guard = null)
            <a href="{{ route('impersonate.leave') }}" class="btn-icon rounded-circle bg-danger bg-opacity-10 border border-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width:32px; height:32px; flex-shrink: 0;" title="Leave Impersonation (Return to Admin)">
                <i class="bi bi-box-arrow-right fs-6"></i>
            </a>
        @endImpersonating

        <div class="dropdown d-flex align-items-center ms-1">
            <a href="#" class="user-profile-toggle p-1" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 0.85rem; margin-right: 0.2rem;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="user-info d-none d-lg-flex me-1">
                    <span class="user-name">{{ strtoupper(Auth::user()->name) }}</span>
                    <span class="user-role">{{ Auth::user()->roles->first()->name ?? 'User' }}</span>
                </div>
                <i class="bi bi-caret-down-fill text-secondary" style="font-size: 9px;"></i>
            </a>
            
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom" aria-labelledby="userDropdown">
                @impersonating($guard = null)
                    <li>
                        <a class="dropdown-item text-danger fw-semibold" href="{{ route('impersonate.leave') }}">
                            <i class="bi bi-x-circle me-2"></i>Leave Impersonation
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                @endImpersonating
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Log Out
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('openSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleDesktopBtn = document.getElementById('toggleSidebarDesktop');

        function openMobileSidebar() {
            if (sidebar) sidebar.classList.add('show');
            if (backdrop) backdrop.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileSidebar() {
            if (sidebar) sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('show');
            document.body.style.overflow = '';
        }

        // Mobile sidebar open / close toggle button
        if (openBtn) {
            openBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (sidebar && sidebar.classList.contains('show')) {
                    closeMobileSidebar();
                } else {
                    openMobileSidebar();
                }
            });
        }
        
        // Close when clicking the backdrop overlay
        if (backdrop) {
            backdrop.addEventListener('click', () => {
                closeMobileSidebar();
            });
        }

        // Close when clicking anywhere outside the sidebar on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 992 && sidebar && sidebar.classList.contains('show')) {
                if (!sidebar.contains(e.target) && openBtn && !openBtn.contains(e.target)) {
                    closeMobileSidebar();
                }
            }
        });

        // Close mobile sidebar when clicking a navigation menu link
        if (sidebar) {
            const menuLinks = sidebar.querySelectorAll('.menu-link');
            menuLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        closeMobileSidebar();
                    }
                });
            });
        }

        // Close mobile sidebar on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 992 && sidebar && sidebar.classList.contains('show')) {
                closeMobileSidebar();
            }
        });

        // Desktop sidebar collapse toggle
        if (toggleDesktopBtn) {
            toggleDesktopBtn.addEventListener('click', () => {
                document.body.classList.toggle('sidebar-collapsed');
                const isCollapsed = document.body.classList.contains('sidebar-collapsed');
                localStorage.setItem('sidebar-collapsed', isCollapsed);
            });
        }

        // Theme Toggle Logic
        const themeToggle = document.getElementById('themeToggle');
        
        // Setup initial icon based on HTML attribute
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        if (currentTheme === 'dark') {
            themeToggle.innerHTML = '<i class="bi bi-sun text-warning"></i>';
        } else {
            themeToggle.innerHTML = '<i class="bi bi-moon"></i>';
        }

        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-bs-theme');
            const newTheme = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            if (newTheme === 'dark') {
                themeToggle.innerHTML = '<i class="bi bi-sun text-warning"></i>';
            } else {
                themeToggle.innerHTML = '<i class="bi bi-moon"></i>';
            }
        });
    });
</script>
