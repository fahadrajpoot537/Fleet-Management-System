@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'Users Management')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Users</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
            <h5 class="mb-0">All Users</h5>
            @if(hasPermission('create-users'))
                <a href="{{ auth()->user()->isAdmin() ? route('admin.users.create') : route('manager.users.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-2"></i>Create User
                </a>
            @endif
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Filter Section -->
            <div class="row mb-3" id="usersFilterSection">
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded" style="background-color: var(--sidebar-hover);">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                            <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                        </div>
                        <select class="form-select form-select-sm" id="roleFilterUsers" style="width: auto; min-width: 140px;">
                            <option value="">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="employee">Employee</option>
                        </select>
                        <select class="form-select form-select-sm" id="dateFilterUsers" style="width: auto; min-width: 130px;">
                            <option value="">All Dates</option>
                            <option value="today">Today</option>
                            <option value="week">Last 7 Days</option>
                            <option value="month">Last 30 Days</option>
                            <option value="year">Last Year</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersUsers">
                            <i class="bi bi-x-circle me-1"></i>Clear
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="usersTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr data-role="{{ strtolower($user->getPrimaryRole()?->slug ?? 'no-role') }}" data-created-date="{{ $user->created_at->format('Y-m-d') }}">
                                <td>
                                    @if($user->image)
                                        <img src="{{ asset('storage/' . $user->image) }}" 
                                             alt="User Image" 
                                             class="rounded-circle img-fluid" 
                                             style="width: 36px; height: 36px; object-fit: cover; max-width: 100%;">
                                    @else
                                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" 
                                             style="width: 36px; height: 36px; font-size: 0.875rem;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $user->name }}</div>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </td>
                                <td>
                                    @if($user->getPrimaryRole())
                                        <span class="badge bg-primary">{{ $user->getPrimaryRole()->name }}</span>
                                    @else
                                        <span class="badge bg-secondary">No Role</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $user->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if(hasPermission('edit-users'))
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.users.edit', $user->id) : route('manager.users.edit', $user->id) }}" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        @if(hasPermission('delete-users') && $user->id !== auth()->id())
                                            <form action="{{ auth()->user()->isAdmin() ? route('admin.users.destroy', $user->id) : route('manager.users.destroy', $user->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Global filter variables for users
var usersRoleFilter = '';
var usersDateFilter = '';

// Custom filter function
$.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
    if (settings.nTable.id !== 'usersTable') return true;
    
    var $row = $(settings.aoData[dataIndex].nTr);
    var role = $row.attr('data-role') || '';
    var createdDate = $row.attr('data-created-date') || '';
    
    // Role filter
    if (usersRoleFilter && role !== usersRoleFilter) return false;
    
    // Date filter
    if (usersDateFilter && createdDate) {
        var rowDate = new Date(createdDate);
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));
        
        if (usersDateFilter === 'today' && daysDiff !== 0) return false;
        if (usersDateFilter === 'week' && daysDiff > 7) return false;
        if (usersDateFilter === 'month' && daysDiff > 30) return false;
        if (usersDateFilter === 'year' && daysDiff > 365) return false;
    }
    
    return true;
});

$(document).ready(function() {
    var table = $('#usersTable').DataTable({
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
        order: [[4, 'desc']],
        columnDefs: [
            { orderable: false, targets: [0, 5] },
            { targets: '_all', className: 'text-nowrap' }
        ],
        language: {
            search: "",
            searchPlaceholder: "Search users...",
            lengthMenu: "Show _MENU_",
            paginate: {
                first: "<i class='bi bi-chevron-double-left'></i>",
                last: "<i class='bi bi-chevron-double-right'></i>",
                next: "<i class='bi bi-chevron-right'></i>",
                previous: "<i class='bi bi-chevron-left'></i>"
            }
        }
    });

    // Filter event handlers
    $('#roleFilterUsers').on('change', function() {
        usersRoleFilter = $(this).val();
        table.draw();
    });
    
    $('#dateFilterUsers').on('change', function() {
        usersDateFilter = $(this).val();
        table.draw();
    });
    
    $('#clearFiltersUsers').on('click', function() {
        usersRoleFilter = '';
        usersDateFilter = '';
        $('#roleFilterUsers').val('');
        $('#dateFilterUsers').val('');
        table.draw();
    });
});
</script>
@endpush
@endsection

