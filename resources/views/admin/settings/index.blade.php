@extends('layouts.app')

@section('title', 'Settings & Activity Logs')
@section('page-title', 'Settings & Activity Logs')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Settings</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="activity-logs-tab" data-bs-toggle="tab" data-bs-target="#activity-logs" type="button" role="tab" aria-controls="activity-logs" aria-selected="true">
                <i class="bi bi-list-check me-2"></i>Activity Logs
            </button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="settingsTabsContent">
        <!-- Activity Logs Tab -->
        <div class="tab-pane fade show active" id="activity-logs" role="tabpanel" aria-labelledby="activity-logs-tab">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Activity Logs</h5>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="bi bi-funnel me-1"></i>Filters
                        @if(request()->hasAny(['action', 'model_type', 'user_id', 'date_from', 'date_to']))
                            <span class="badge bg-light text-dark ms-1">{{ collect(request()->only(['action', 'model_type', 'user_id', 'date_from', 'date_to']))->filter()->count() }}</span>
                        @endif
                    </button>
                </div>
                <div class="card-body">

                    <!-- Activity Logs Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 12%;">Date & Time</th>
                                    <th style="width: 15%;">User</th>
                                    <th style="width: 10%;">Action</th>
                                    <th style="width: 35%;">Description</th>
                                    <th style="width: 15%;">Model</th>
                                    <th style="width: 13%;">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activityLogs ?? [] as $log)
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ $log->created_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-medium">{{ $log->user->name ?? 'System' }}</div>
                                            @if($log->user)
                                                <small class="text-muted d-block">{{ Str::limit($log->user->email, 25) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge 
                                                @if($log->action == 'created') bg-success
                                                @elseif($log->action == 'updated') bg-info
                                                @elseif($log->action == 'deleted') bg-danger
                                                @else bg-secondary
                                                @endif">
                                                {{ ucfirst($log->action) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-break">{{ Str::limit($log->description, 100) }}</div>
                                        </td>
                                        <td>
                                            @if($log->model_type)
                                                <span class="badge bg-secondary">{{ class_basename($log->model_type) }}</span>
                                                @if($log->model_id)
                                                    <br><small class="text-muted mt-1 d-block">ID: {{ $log->model_id }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="font-monospace">{{ $log->ip_address ?? '-' }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-list-check" style="font-size: 3rem; color: var(--body-text); opacity: 0.3;"></i>
                                            <p class="text-muted mt-3 mb-0">No activity logs found</p>
                                            @if(request()->hasAny(['action', 'model_type', 'user_id', 'date_from', 'date_to']))
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.settings.index') : (auth()->user()->isManager() ? route('manager.settings.index') : route('employee.settings.index')) }}" class="btn btn-sm btn-outline-primary mt-2">
                                                    <i class="bi bi-x-circle me-1"></i>Clear Filters
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($activityLogs) && $activityLogs->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $activityLogs->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: var(--card-bg); color: var(--card-text); border-color: var(--card-border);">
            <div class="modal-header border-bottom" style="border-color: var(--card-border);">
                <h5 class="modal-title" id="filterModalLabel">
                    <i class="bi bi-funnel me-2"></i>Filter Activity Logs
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="GET" action="{{ auth()->user()->isAdmin() ? route('admin.settings.index') : (auth()->user()->isManager() ? route('manager.settings.index') : route('employee.settings.index')) }}">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="modal_action" class="form-label">Action</label>
                            <select class="form-select" id="modal_action" name="action">
                                <option value="">All Actions</option>
                                @foreach($actions ?? [] as $action)
                                    <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="modal_model_type" class="form-label">Model Type</label>
                            <select class="form-select" id="modal_model_type" name="model_type">
                                <option value="">All Types</option>
                                @foreach($modelTypes ?? [] as $modelType)
                                    <option value="{{ $modelType }}" {{ request('model_type') == $modelType ? 'selected' : '' }}>{{ class_basename($modelType) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="modal_user_id" class="form-label">User</label>
                            <select class="form-select" id="modal_user_id" name="user_id">
                                <option value="">All Users</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="modal_date_from" class="form-label">Date From</label>
                            <input type="date" class="form-control" id="modal_date_from" name="date_from" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="modal_date_to" class="form-label">Date To</label>
                            <input type="date" class="form-control" id="modal_date_to" name="date_to" value="{{ request('date_to') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--card-border);">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.settings.index') : (auth()->user()->isManager() ? route('manager.settings.index') : route('employee.settings.index')) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Clear All
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

