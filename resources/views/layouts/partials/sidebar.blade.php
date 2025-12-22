<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ url('/') }}" class="sidebar-brand">
            <img src="{{ asset('arrowlogo1.png') }}" alt="Logo" class="sidebar-logo">
        </a>
    </div>

    <!-- Quick Action Button -->
    <div class="sidebar-action">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create') : (auth()->user()->isManager() ? route('manager.bookings.create') : route('employee.bookings.create')) }}"
            class="sidebar-action-btn">
            <i class="bi bi-plus-lg"></i>
            <span>New Booking</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="{{ secure_route('dashboard') }}"
                    class="sidebar-menu-link {{ is_route_active(['dashboard', 'admin.dashboard', 'manager.dashboard', 'employee.dashboard']) ? 'active' : '' }}">
                    <div class="menu-icon">
                        <i class="bi bi-grid-1x2"></i>
                    </div>
                    <span>Dashboard</span>
                </a>
            </li>
            @if(hasPermission('view-users'))
                <li class="sidebar-menu-item">
                    <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.users.index') : secure_route('manager.users.index') }}"
                        class="sidebar-menu-link {{ is_route_active(['admin.users.*', 'manager.users.*']) ? 'active' : '' }}">
                        <div class="menu-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <span>Users</span>
                    </a>
                </li>
            @endif
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.cars.index') : (auth()->user()->isManager() ? secure_route('manager.cars.index') : secure_route('employee.cars.index')) }}"
                    class="sidebar-menu-link {{ is_route_active(['admin.cars.*', 'manager.cars.*', 'employee.cars.*']) ? 'active' : '' }}">
                    <div class="menu-icon">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <span>Cars</span>
                </a>
            </li>
            @if(auth()->user()->isAdmin())
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.website-cars.index') }}"
                        class="sidebar-menu-link {{ is_route_active(['admin.website-cars.*']) ? 'active' : '' }}">
                        <div class="menu-icon">
                            <i class="bi bi-globe"></i>
                        </div>
                        <span>Cars for Websites</span>
                    </a>
                </li>
            @endif
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.drivers.index') : (auth()->user()->isManager() ? secure_route('manager.drivers.index') : secure_route('employee.drivers.index')) }}"
                    class="sidebar-menu-link {{ is_route_active(['admin.drivers.*', 'manager.drivers.*', 'employee.drivers.*']) ? 'active' : '' }}">
                    <div class="menu-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <span>Drivers</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.bookings.index') : (auth()->user()->isManager() ? secure_route('manager.bookings.index') : secure_route('employee.bookings.index')) }}"
                    class="sidebar-menu-link {{ is_route_active(['admin.bookings.*', 'manager.bookings.*', 'employee.bookings.*']) ? 'active' : '' }}">
                    <div class="menu-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <span>Bookings</span>
                </a>
            </li>
            @if(hasPermission('manage-roles'))
                <li class="sidebar-menu-item">
                    <a href="{{ secure_route('admin.roles.index') }}"
                        class="sidebar-menu-link {{ is_route_active(['admin.roles.*', 'admin.permissions.*']) ? 'active' : '' }}">
                        <div class="menu-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <span>Roles & Permissions</span>
                    </a>
                </li>
            @endif
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.settings.index') : (auth()->user()->isManager() ? secure_route('manager.settings.index') : secure_route('employee.settings.index')) }}"
                    class="sidebar-menu-link {{ is_route_active(['admin.settings.*', 'manager.settings.*', 'employee.settings.*']) ? 'active' : '' }}">
                    <div class="menu-icon">
                        <i class="bi bi-gear"></i>
                    </div>
                    <span>Settings</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.help.index') : (auth()->user()->isManager() ? secure_route('manager.help.index') : secure_route('employee.help.index')) }}"
                    class="sidebar-menu-link {{ is_route_active(['admin.help.*', 'manager.help.*', 'employee.help.*']) ? 'active' : '' }}">
                    <div class="menu-icon">
                        <i class="bi bi-question-circle"></i>
                    </div>
                    <span>Help</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<style>
    /* Modern Sidebar Styles - H-care Inspired */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: var(--sidebar-bg);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        display: flex;
        flex-direction: column;
        border-right: 1px solid var(--sidebar-border);
    }

    .sidebar-header {
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid var(--sidebar-border);
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .sidebar-logo {
        height: 40px;
        width: auto;
        max-width: 160px;
        object-fit: contain;
    }

    /* Quick Action Button */
    .sidebar-action {
        padding: 1rem 1rem 0.5rem;
    }

    .sidebar-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        padding: 0.875rem 1rem;
        background: linear-gradient(135deg, #2596be 0%, #4eb387 60%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(37, 150, 190, 0.25);
    }

    .sidebar-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 150, 190, 0.35);
        color: #ffffff;
    }

    .sidebar-action-btn i {
        font-size: 1rem;
    }

    /* Sidebar Navigation */
    .sidebar-nav {
        flex: 1;
        overflow-y: auto;
        padding: 0.5rem 0;
    }

    .sidebar-nav::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-nav::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: var(--sidebar-border);
        border-radius: 2px;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-menu-item {
        margin: 0.25rem 0.75rem;
    }

    .sidebar-menu-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        color: var(--sidebar-text);
        text-decoration: none;
        border-radius: 10px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        gap: 0.75rem;
    }

    .menu-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--sidebar-hover);
        transition: all 0.2s ease;
    }

    .menu-icon i {
        font-size: 1.1rem;
        color: var(--sidebar-text);
        opacity: 0.7;
    }

    .sidebar-menu-link:hover {
        background: var(--sidebar-hover);
        color: var(--sidebar-text);
    }

    .sidebar-menu-link:hover .menu-icon {
        background: rgba(37, 150, 190, 0.15);
    }

    .sidebar-menu-link:hover .menu-icon i {
        color: var(--primary-color);
        opacity: 1;
    }

    /* Active State */
    .sidebar-menu-link.active {
        background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(37, 150, 190, 0.3);
    }

    .sidebar-menu-link.active .menu-icon {
        background: rgba(255, 255, 255, 0.2) !important;
    }

    .sidebar-menu-link.active .menu-icon i {
        color: #ffffff !important;
        opacity: 1 !important;
    }

    .sidebar-menu-link.active span {
        color: #ffffff !important;
    }

    /* Mobile Styles */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }
    }
</style>