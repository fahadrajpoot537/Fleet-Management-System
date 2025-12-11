<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ url('/') }}" class="sidebar-brand">
            <img src="{{ asset('arrowlogo1.png') }}" alt="Logo" width="100%" class="sidebar-logo img-fluid" style="max-width: 100%;">
        </a>
    </div>

    <nav>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="{{ secure_route('dashboard') }}" class="sidebar-menu-link {{ is_route_active(['dashboard', 'admin.dashboard', 'manager.dashboard', 'employee.dashboard']) ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            @if(hasPermission('view-users'))
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.users.index') : secure_route('manager.users.index') }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.users.*', 'manager.users.*']) ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
            </li>
            @endif
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.cars.index') : (auth()->user()->isManager() ? secure_route('manager.cars.index') : secure_route('employee.cars.index')) }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.cars.*', 'manager.cars.*', 'employee.cars.*']) ? 'active' : '' }}">
                    <i class="bi bi-car-front"></i>
                    <span>Cars</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.drivers.index') : (auth()->user()->isManager() ? secure_route('manager.drivers.index') : secure_route('employee.drivers.index')) }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.drivers.*', 'manager.drivers.*', 'employee.drivers.*']) ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Drivers</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.bookings.index') : (auth()->user()->isManager() ? secure_route('manager.bookings.index') : secure_route('employee.bookings.index')) }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.bookings.*', 'manager.bookings.*', 'employee.bookings.*']) ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    <span>Bookings</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.driver-weekly-reports.index') : (auth()->user()->isManager() ? secure_route('manager.driver-weekly-reports.index') : secure_route('employee.driver-weekly-reports.index')) }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.driver-weekly-reports.*', 'manager.driver-weekly-reports.*', 'employee.driver-weekly-reports.*']) ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Drivers Weekly Report</span>
                </a>
            </li>
            
            @if(hasPermission('manage-roles'))
            <li class="sidebar-menu-item">
                <a href="{{ secure_route('admin.roles.index') }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.roles.*', 'admin.permissions.*']) ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i>
                    <span>Roles & Permissions</span>
                </a>
            </li>
            @endif
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.settings.index') : (auth()->user()->isManager() ? secure_route('manager.settings.index') : secure_route('employee.settings.index')) }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.settings.*', 'manager.settings.*', 'employee.settings.*']) ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="{{ auth()->user()->isAdmin() ? secure_route('admin.help.index') : (auth()->user()->isManager() ? secure_route('manager.help.index') : secure_route('employee.help.index')) }}" 
                   class="sidebar-menu-link {{ is_route_active(['admin.help.*', 'manager.help.*', 'employee.help.*']) ? 'active' : '' }}">
                    <i class="bi bi-question-circle"></i>
                    <span>Help</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

