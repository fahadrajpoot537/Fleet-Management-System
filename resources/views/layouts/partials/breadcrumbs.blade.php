<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="background-color: transparent; padding: 0; font-size: 0.875rem;">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none; transition: opacity 0.2s ease;">
                <i class="bi bi-house-door me-1"></i>Dashboard
            </a>
        </li>
        @hasSection('breadcrumbs')
            @yield('breadcrumbs')
        @endif
    </ol>
</nav>

