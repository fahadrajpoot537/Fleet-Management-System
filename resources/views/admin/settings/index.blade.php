@extends('layouts.app')

@section('title', 'Settings & Activity Logs')
@section('page-title', 'Activity Logs')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Settings</li>
@endsection

@push('styles')
<style>
    .settings-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .activity-card {
        background: var(--card-bg);
        border-radius: 16px;
        border: 1px solid var(--card-border);
        overflow: hidden;
    }

    .activity-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--card-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .activity-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .activity-title i {
        font-size: 1.5rem;
        color: #42a173;
    }

    .activity-title h5 {
        margin: 0;
        font-weight: 600;
        color: var(--body-text);
    }

    /* Filter Section */
    .filter-section {
        padding: 1rem 1.5rem;
        background: var(--body-bg);
        border-bottom: 1px solid var(--card-border);
    }

    .filter-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }

    .filter-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-item label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #64748b;
        white-space: nowrap;
    }

    .filter-item select,
    .filter-item input {
        font-size: 0.8rem;
        padding: 0.4rem 0.75rem;
        border: 1px solid var(--card-border);
        border-radius: 8px;
        background: var(--card-bg);
        color: var(--body-text);
        min-width: 130px;
    }

    .filter-item select:focus,
    .filter-item input:focus {
        border-color: #42a173;
        outline: none;
        box-shadow: 0 0 0 2px rgba(66, 161, 115, 0.1);
    }

    .filter-actions {
        display: flex;
        gap: 0.5rem;
        margin-left: auto;
    }

    .btn-filter {
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-apply {
        background: linear-gradient(135deg, #42a173 0%, #2d7555 100%);
        color: #fff;
        border: none;
    }

    .btn-apply:hover {
        color: #fff;
        box-shadow: 0 2px 8px rgba(66, 161, 115, 0.3);
    }

    .btn-clear {
        background: transparent;
        border: 1px solid var(--card-border);
        color: var(--body-text);
    }

    .btn-clear:hover {
        border-color: #ef4444;
        color: #ef4444;
    }

    /* Active Filters Badge */
    .active-filters {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        padding: 0.75rem 1.5rem;
        background: rgba(66, 161, 115, 0.05);
        border-bottom: 1px solid var(--card-border);
    }

    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.65rem;
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 20px;
        font-size: 0.75rem;
        color: var(--body-text);
    }

    .filter-tag i {
        cursor: pointer;
        color: #64748b;
    }

    .filter-tag i:hover {
        color: #ef4444;
    }

    /* Table Styles */
    .activity-table {
        width: 100%;
        font-size: 0.8rem;
    }

    .activity-table th {
        padding: 0.875rem 1rem;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        background: var(--body-bg);
        border-bottom: 1px solid var(--card-border);
    }

    .activity-table td {
        padding: 0.875rem 1rem;
        border-bottom: 1px solid var(--card-border);
        vertical-align: middle;
    }

    .activity-table tbody tr:hover {
        background: var(--sidebar-hover);
    }

    .activity-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Log Entry Styles */
    .log-date {
        font-weight: 600;
        color: var(--body-text);
        font-size: 0.8rem;
    }

    .log-time {
        font-size: 0.7rem;
        color: #64748b;
    }

    .log-user {
        font-weight: 500;
        color: var(--body-text);
    }

    .log-email {
        font-size: 0.7rem;
        color: #64748b;
    }

    .action-badge {
        padding: 0.3rem 0.65rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .action-badge.created {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }

    .action-badge.updated {
        background: rgba(59, 130, 246, 0.12);
        color: #3b82f6;
    }

    .action-badge.deleted {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
    }

    .action-badge.default {
        background: rgba(107, 114, 128, 0.12);
        color: #6b7280;
    }

    .model-badge {
        background: var(--body-bg);
        color: var(--body-text);
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .log-description {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .log-ip {
        font-family: monospace;
        font-size: 0.75rem;
        color: #64748b;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--body-text);
        opacity: 0.2;
    }

    /* Pagination */
    .pagination-section {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--card-border);
        display: flex;
        justify-content: center;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .filter-row {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-item {
            width: 100%;
        }

        .filter-item select,
        .filter-item input {
            flex: 1;
        }

        .filter-actions {
            margin-left: 0;
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>
@endpush

@section('content')
<div class="settings-container">
    <div class="activity-card">
        <div class="activity-header">
            <div class="activity-title">
                <i class="bi bi-activity"></i>
                <h5>Activity Logs</h5>
            </div>
            <small class="text-muted">Track all system activities and changes</small>
        </div>

        <!-- Filter Section -->
        <form method="GET" action="{{ auth()->user()->isAdmin() ? route('admin.settings.index') : (auth()->user()->isManager() ? route('manager.settings.index') : route('employee.settings.index')) }}" id="filterForm">
            <div class="filter-section">
                <div class="filter-row">
                    <div class="filter-item">
                        <label>Action:</label>
                        <select name="action" onchange="document.getElementById('filterForm').submit()">
                            <option value="">All Actions</option>
                            @foreach($actions ?? [] as $action)
                                <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-item">
                        <label>Model:</label>
                        <select name="model_type" onchange="document.getElementById('filterForm').submit()">
                            <option value="">All Types</option>
                            @foreach($modelTypes ?? [] as $modelType)
                                <option value="{{ $modelType }}" {{ request('model_type') == $modelType ? 'selected' : '' }}>{{ class_basename($modelType) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-item">
                        <label>User:</label>
                        <select name="user_id" onchange="document.getElementById('filterForm').submit()">
                            <option value="">All Users</option>
                            @foreach($users ?? [] as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-item">
                        <label>From:</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" onchange="document.getElementById('filterForm').submit()">
                    </div>
                    <div class="filter-item">
                        <label>To:</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" onchange="document.getElementById('filterForm').submit()">
                    </div>
                    <div class="filter-actions">
                        @if(request()->hasAny(['action', 'model_type', 'user_id', 'date_from', 'date_to']))
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.settings.index') : (auth()->user()->isManager() ? route('manager.settings.index') : route('employee.settings.index')) }}" class="btn btn-filter btn-clear">
                                <i class="bi bi-x-circle me-1"></i>Clear
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        <!-- Active Filters Display -->
        @if(request()->hasAny(['action', 'model_type', 'user_id', 'date_from', 'date_to']))
            <div class="active-filters">
                <span style="font-size: 0.75rem; color: #64748b; margin-right: 0.5rem;">Active:</span>
                @if(request('action'))
                    <span class="filter-tag">
                        Action: {{ ucfirst(request('action')) }}
                    </span>
                @endif
                @if(request('model_type'))
                    <span class="filter-tag">
                        Model: {{ class_basename(request('model_type')) }}
                    </span>
                @endif
                @if(request('user_id'))
                    @php $filterUser = ($users ?? collect())->firstWhere('id', request('user_id')); @endphp
                    @if($filterUser)
                        <span class="filter-tag">
                            User: {{ $filterUser->name }}
                        </span>
                    @endif
                @endif
                @if(request('date_from'))
                    <span class="filter-tag">
                        From: {{ request('date_from') }}
                    </span>
                @endif
                @if(request('date_to'))
                    <span class="filter-tag">
                        To: {{ request('date_to') }}
                    </span>
                @endif
            </div>
        @endif

        <!-- Activity Table -->
        <div style="overflow-x: auto;">
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Model</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activityLogs ?? [] as $log)
                        <tr>
                            <td>
                                <div class="log-date">{{ $log->created_at->format('d/m/Y') }}</div>
                                <div class="log-time">{{ $log->created_at->format('h:i A') }}</div>
                            </td>
                            <td>
                                <div class="log-user">{{ $log->user->name ?? 'System' }}</div>
                                @if($log->user)
                                    <div class="log-email">{{ Str::limit($log->user->email, 20) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="action-badge {{ $log->action == 'created' ? 'created' : ($log->action == 'updated' ? 'updated' : ($log->action == 'deleted' ? 'deleted' : 'default')) }}">
                                    {{ ucfirst($log->action) }}
                                </span>
                            </td>
                            <td>
                                <div class="log-description" title="{{ $log->description }}">
                                    {{ Str::limit($log->description, 50) }}
                                </div>
                            </td>
                            <td>
                                @if($log->model_type)
                                    <span class="model-badge">{{ class_basename($log->model_type) }}</span>
                                    @if($log->model_id)
                                        <div style="font-size: 0.65rem; color: #64748b; margin-top: 0.2rem;">ID: {{ $log->model_id }}</div>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="log-ip">{{ $log->ip_address ?? '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-activity"></i>
                                    <h5 style="color: var(--body-text); margin-top: 1rem;">No Activity Logs</h5>
                                    <p class="text-muted">No logs found matching your filters</p>
                                    @if(request()->hasAny(['action', 'model_type', 'user_id', 'date_from', 'date_to']))
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.settings.index') : (auth()->user()->isManager() ? route('manager.settings.index') : route('employee.settings.index')) }}" class="btn btn-sm btn-outline-primary mt-2">
                                            <i class="bi bi-x-circle me-1"></i>Clear Filters
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(isset($activityLogs) && $activityLogs->hasPages())
            <div class="pagination-section">
                {{ $activityLogs->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
