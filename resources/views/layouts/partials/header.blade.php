<header class="main-header">
    <div class="header-left">
        <button class="menu-toggle" id="menuToggle" type="button">
            <i class="bi bi-list"></i>
        </button>
        
        <!-- Global Live Search -->
        <div class="header-search">
            <div class="search-wrapper">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="form-control search-input" id="globalSearchInput" placeholder="Search..." autocomplete="off">
                <div class="search-results-dropdown" id="searchResultsDropdown">
                    <div class="search-loading" id="searchLoading" style="display: none;">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <span class="ms-2">Searching...</span>
                    </div>
                    <div id="searchResults"></div>
                    <div class="search-no-results" id="searchNoResults" style="display: none;">
                        <i class="bi bi-search"></i>
                        <span>No results found</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="header-right">
        <!-- Theme Toggle -->
        <button class="header-icon-btn" id="themeToggle" type="button" title="Toggle Theme">
            <i class="bi bi-moon"></i>
        </button>

        <!-- Notifications -->
        <div class="dropdown" id="notificationDropdown">
            <button class="header-icon-btn position-relative" type="button" data-bs-toggle="dropdown" id="notificationBtn">
                <i class="bi bi-bell"></i>
                <span class="notification-badge" style="display: none;" id="notificationBadge">0</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end notification-dropdown" id="notificationList">
                <li class="dropdown-header-custom">
                    <span class="fw-semibold">Notifications</span>
                    <a href="#" id="markAllReadBtn" class="mark-all-btn" style="display: none;">Mark all read</a>
                </li>
                <li id="notificationItems">
                    <div class="empty-notifications">
                        <i class="bi bi-bell-slash"></i>
                        <span>No new notifications</span>
                    </div>
                </li>
            </ul>
        </div>

        <!-- User Menu -->
        <div class="dropdown user-dropdown-wrapper">
            <button class="header-user-btn" type="button" data-bs-toggle="dropdown">
                @if(auth()->user()->image)
                    <img src="{{ asset('storage/' . auth()->user()->image) }}" alt="User" class="user-avatar">
                @else
                    <div class="user-avatar-placeholder">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                @endif
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name ?? 'User' }}</span>
                </div>
                <i class="bi bi-chevron-down chevron-icon"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end user-dropdown">
                <li class="dropdown-user-header">
                    <div class="d-flex align-items-center">
                        @if(auth()->user()->image)
                            <img src="{{ asset('storage/' . auth()->user()->image) }}" alt="User" class="dropdown-avatar">
                        @else
                            <div class="dropdown-avatar-placeholder">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                        <div class="ms-3">
                            <div class="fw-semibold">{{ auth()->user()->name ?? 'User' }}</div>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </div>
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                <li><a class="dropdown-item" href="{{ auth()->user()->isAdmin() ? secure_route('admin.settings.index') : (auth()->user()->isManager() ? secure_route('manager.settings.index') : secure_route('employee.settings.index')) }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<style>
/* Modern Professional Header - H-care Inspired */
.main-header {
    background: var(--header-bg);
    height: 70px;
    padding: 0 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--sidebar-border);
    position: sticky;
    top: 0;
    z-index: 999;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Menu Toggle */
.menu-toggle {
    display: none;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: none;
    background: transparent;
    color: var(--header-text);
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 1.25rem;
}

.menu-toggle:hover {
    background: var(--sidebar-hover);
}

/* Search Styles */
.header-search {
    display: block;
}

.search-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 0.9rem;
}

.search-input {
    width: 280px;
    height: 44px;
    padding-left: 42px;
    padding-right: 14px;
    border: 1px solid var(--sidebar-border);
    border-radius: 12px;
    background: var(--body-bg);
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

.search-input:focus {
    width: 350px;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(66, 161, 115, 0.1);
    background: var(--card-bg);
}

.search-input::placeholder {
    color: #9ca3af;
}

/* Search Results Dropdown */
.search-results-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    right: 0;
    min-width: 350px;
    max-width: 500px;
    max-height: 420px;
    overflow-y: auto;
    background: var(--card-bg);
    border: 1px solid var(--sidebar-border);
    border-radius: 14px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    z-index: 1050;
    display: none;
}

.search-results-dropdown.show {
    display: block;
}

.search-result-item {
    display: flex;
    align-items: center;
    padding: 0.875rem 1rem;
    text-decoration: none;
    color: var(--body-text);
    border-bottom: 1px solid var(--sidebar-border);
    transition: all 0.15s ease;
}

.search-result-item:last-child {
    border-bottom: none;
}

.search-result-item:hover {
    background: var(--sidebar-hover);
    color: var(--body-text);
}

.search-result-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.875rem;
    font-size: 1.1rem;
}

.search-result-icon.car { background: rgba(16, 185, 129, 0.12); color: #10b981; }
.search-result-icon.driver { background: rgba(59, 130, 246, 0.12); color: #3b82f6; }
.search-result-icon.booking { background: rgba(168, 85, 247, 0.12); color: #a855f7; }
.search-result-icon.invoice { background: rgba(249, 115, 22, 0.12); color: #f97316; }
.search-result-icon.user { background: rgba(107, 114, 128, 0.12); color: #6b7280; }
.search-result-icon.ledger { background: rgba(14, 165, 233, 0.12); color: #0ea5e9; }

.search-result-content {
    flex: 1;
    min-width: 0;
}

.search-result-title {
    font-weight: 600;
    font-size: 0.875rem;
    margin-bottom: 0.125rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.search-result-subtitle {
    font-size: 0.75rem;
    color: #9ca3af;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.search-result-badge {
    font-size: 0.65rem;
    padding: 0.3rem 0.6rem;
    border-radius: 6px;
    margin-left: 0.5rem;
    white-space: nowrap;
}

.search-loading, .search-no-results {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    color: #9ca3af;
    font-size: 0.875rem;
}

.search-no-results i {
    font-size: 1.5rem;
    margin-right: 0.75rem;
    opacity: 0.5;
}

.search-category-header {
    padding: 0.625rem 1rem;
    font-size: 0.7rem;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: var(--sidebar-hover);
    border-bottom: 1px solid var(--sidebar-border);
}

/* Header Icon Buttons */
.header-icon-btn {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    border: none;
    background: transparent;
    color: var(--header-text);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 1.2rem;
    position: relative;
}

.header-icon-btn:hover {
    background: var(--sidebar-hover);
    color: var(--primary-color);
}

/* Notification Badge */
.notification-badge {
    position: absolute;
    top: 6px;
    right: 6px;
    min-width: 18px;
    height: 18px;
    font-size: 0.65rem;
    font-weight: 600;
    background: #ef4444;
    color: #fff;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
}

/* Notification Dropdown */
.notification-dropdown {
    width: 380px;
    max-width: 90vw;
    max-height: 450px;
    overflow-y: auto;
    border: 1px solid var(--sidebar-border);
    border-radius: 14px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    padding: 0;
}

.notification-dropdown .dropdown-item {
    padding: 0.875rem 1rem;
    white-space: normal;
    word-wrap: break-word;
    line-height: 1.4;
    border-bottom: 1px solid var(--sidebar-border);
}

.notification-dropdown .dropdown-item:last-child {
    border-bottom: none;
}

.notification-dropdown .dropdown-item:hover {
    background: var(--sidebar-hover);
}

.dropdown-header-custom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--sidebar-border);
    background: var(--card-bg);
}

.mark-all-btn {
    font-size: 0.75rem;
    color: var(--primary-color);
    text-decoration: none;
}

.mark-all-btn:hover {
    text-decoration: underline;
}

.empty-notifications {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2.5rem;
    color: #9ca3af;
}

.empty-notifications i {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    opacity: 0.4;
}

.empty-notifications span {
    font-size: 0.875rem;
}

/* User Button */
.header-user-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 6px 12px 6px 6px;
    border: 1px solid var(--sidebar-border);
    border-radius: 12px;
    background: var(--card-bg);
    cursor: pointer;
    transition: all 0.2s ease;
}

.header-user-btn:hover {
    border-color: var(--primary-color);
    box-shadow: 0 2px 12px rgba(66, 161, 115, 0.12);
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    object-fit: cover;
}

.user-avatar-placeholder {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9rem;
}

.user-info {
    text-align: left;
}

.user-name {
    display: block;
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--header-text);
}

.chevron-icon {
    font-size: 0.75rem;
    color: #9ca3af;
    transition: transform 0.2s ease;
}

.header-user-btn[aria-expanded="true"] .chevron-icon {
    transform: rotate(180deg);
}

/* User Dropdown */
.user-dropdown {
    width: 280px;
    border: 1px solid var(--sidebar-border);
    border-radius: 14px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    padding: 0;
    overflow: hidden;
}

.dropdown-user-header {
    padding: 1.25rem;
    background: linear-gradient(135deg, rgba(66, 161, 115, 0.08) 0%, rgba(45, 117, 85, 0.08) 100%);
    border-bottom: 1px solid var(--sidebar-border);
}

.dropdown-avatar {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    object-fit: cover;
}

.dropdown-avatar-placeholder {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.1rem;
}

.user-dropdown .dropdown-item {
    padding: 0.75rem 1.25rem;
    font-size: 0.875rem;
    transition: all 0.15s ease;
}

.user-dropdown .dropdown-item:hover {
    background: var(--sidebar-hover);
}

.user-dropdown .dropdown-item i {
    width: 20px;
    opacity: 0.7;
}

.user-dropdown .dropdown-divider {
    margin: 0.25rem 0;
}

/* Mobile Styles */
@media (max-width: 768px) {
    .menu-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .header-search {
        display: none;
    }
    
    .main-header {
        padding: 0 1rem;
    }
    
    .user-info {
        display: none;
    }
    
    .chevron-icon {
        display: none;
    }
    
    .header-user-btn {
        padding: 6px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('globalSearchInput');
    const searchDropdown = document.getElementById('searchResultsDropdown');
    const searchResults = document.getElementById('searchResults');
    const searchLoading = document.getElementById('searchLoading');
    const searchNoResults = document.getElementById('searchNoResults');
    
    if (!searchInput) return;
    
    let searchTimeout = null;
    let currentQuery = '';
    
    // Debounced search function
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        currentQuery = query;
        
        // Clear previous timeout
        if (searchTimeout) {
            clearTimeout(searchTimeout);
        }
        
        // Hide dropdown if query is too short
        if (query.length < 2) {
            searchDropdown.classList.remove('show');
            return;
        }
        
        // Show loading state
        searchDropdown.classList.add('show');
        searchLoading.style.display = 'flex';
        searchNoResults.style.display = 'none';
        searchResults.innerHTML = '';
        
        // Debounce search
        searchTimeout = setTimeout(function() {
            performSearch(query);
        }, 300);
    });
    
    // Perform search
    function performSearch(query) {
        fetch('/search?q=' + encodeURIComponent(query), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Only update if query hasn't changed
            if (query !== currentQuery) return;
            
            searchLoading.style.display = 'none';
            
            if (data.results.length === 0) {
                searchNoResults.style.display = 'flex';
                searchResults.innerHTML = '';
            } else {
                searchNoResults.style.display = 'none';
                renderResults(data.results);
            }
        })
        .catch(error => {
            console.error('Search error:', error);
            searchLoading.style.display = 'none';
            searchNoResults.style.display = 'flex';
        });
    }
    
    // Render search results
    function renderResults(results) {
        // Group results by type
        const grouped = {};
        results.forEach(item => {
            if (!grouped[item.type]) {
                grouped[item.type] = [];
            }
            grouped[item.type].push(item);
        });
        
        const typeLabels = {
            car: 'Cars',
            driver: 'Drivers',
            booking: 'Bookings',
            invoice: 'Invoices',
            user: 'Users',
            ledger: 'Ledger Entries'
        };
        
        let html = '';
        
        for (const type in grouped) {
            html += `<div class="search-category-header">${typeLabels[type] || type}</div>`;
            
            grouped[type].forEach(item => {
                html += `
                    <a href="${item.url}" class="search-result-item">
                        <div class="search-result-icon ${item.type}">
                            <i class="bi ${item.icon}"></i>
                        </div>
                        <div class="search-result-content">
                            <div class="search-result-title">${escapeHtml(item.title)}</div>
                            <div class="search-result-subtitle">${escapeHtml(item.subtitle)}</div>
                        </div>
                        <span class="badge ${item.badge_class} search-result-badge">${escapeHtml(item.badge)}</span>
                    </a>
                `;
            });
        }
        
        searchResults.innerHTML = html;
    }
    
    // Escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
            searchDropdown.classList.remove('show');
        }
    });
    
    // Show dropdown on focus if there's a query
    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            searchDropdown.classList.add('show');
        }
    });
    
    // Keyboard navigation
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            searchDropdown.classList.remove('show');
            this.blur();
        }
    });
});
</script>
