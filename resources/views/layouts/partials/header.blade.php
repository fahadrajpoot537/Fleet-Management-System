<header class="main-header">
    <div class="d-flex align-items-center">
        <button class="menu-toggle" id="menuToggle" type="button">
            <i class="bi bi-list"></i>
        </button>
        <h4 class="mb-0 ms-3">@yield('page-title', 'Dashboard')</h4>
    </div>
    
    <div class="d-flex align-items-center gap-3">
        <!-- Theme Toggle -->
        <button class="theme-toggle" id="themeToggle" type="button" title="Toggle Theme">
            <i class="bi bi-moon"></i>
        </button>

        <!-- Notifications -->
        <div class="dropdown" id="notificationDropdown">
            <button class="btn btn-link text-decoration-none position-relative" style="color: var(--header-text);" type="button" data-bs-toggle="dropdown" id="notificationBtn">
                <i class="bi bi-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; display: none;" id="notificationBadge">
                    0
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 320px; max-height: 400px; overflow-y: auto;" id="notificationList">
                <li><h6 class="dropdown-header">Notifications</h6></li>
                <li id="notificationItems">
                    <div class="text-center p-3">
                        <small class="text-muted">No notifications</small>
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-center" href="#" id="markAllReadBtn" style="display: none;">
                        <small>Mark all as read</small>
                    </a>
                </li>
            </ul>
        </div>

        <!-- User Menu -->
        <div class="dropdown">
            <button class="btn btn-link text-decoration-none d-flex align-items-center" style="color: var(--header-text);" type="button" data-bs-toggle="dropdown">
                @if(auth()->user()->image)
                    <img src="{{ asset('storage/' . auth()->user()->image) }}" 
                         alt="User" 
                         class="rounded-circle img-fluid" 
                         style="width: 35px; height: 35px; object-fit: cover; max-width: 100%;">
                @else
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                        <i class="bi bi-person"></i>
                    </div>
                @endif
                <span class="ms-2 d-none d-md-inline">{{ auth()->user()->name ?? 'User' }}</span>
                <i class="bi bi-chevron-down ms-1"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="{{ auth()->user()->isAdmin() ? secure_route('admin.settings.index') : (auth()->user()->isManager() ? secure_route('manager.settings.index') : secure_route('employee.settings.index')) }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                @if(auth()->user()->isAdmin())
                <li><hr class="dropdown-divider"></li>
                
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

