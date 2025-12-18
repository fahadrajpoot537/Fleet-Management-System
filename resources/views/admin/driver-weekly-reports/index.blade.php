@extends('layouts.app')

@section('title', 'Drivers Weekly Reports')
@section('page-title', 'Drivers Weekly Reports')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Drivers Weekly Reports</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom" style="background-color: var(--card-bg);">
            <h5 class="mb-0">All Drivers Weekly Reports</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($drivers->count() > 0)
                <!-- Filter Section -->
                <div class="row mb-3" id="weeklyReportsFilterSection">
                    <div class="col-12">
                        <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded" style="background-color: var(--sidebar-hover);">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                                <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                            </div>
                            <select class="form-select form-select-sm" id="chargeTypeFilterWeekly" style="width: auto; min-width: 140px;">
                                <option value="">All Charge Types</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                            <select class="form-select form-select-sm" id="dateFilterWeekly" style="width: auto; min-width: 130px;">
                                <option value="">All Dates</option>
                                <option value="today">Today</option>
                                <option value="week">Last 7 Days</option>
                                <option value="month">Last 30 Days</option>
                                <option value="year">Last Year</option>
                            </select>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersWeekly">
                                <i class="bi bi-x-circle me-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="driversWeeklyReportsTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Driver</th>
                                <th>Car</th>
                                <th>Assigned Mileage</th>
                                <th>Total Weeks</th>
                                <th>Total Mileage</th>
                                <th>Average Weekly</th>
                                <th>Start Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($drivers as $driver)
                                @php
                                    $activeBooking = $driver->activeBooking;
                                @endphp
                                <tr data-driver-id="{{ $driver->id }}" data-car-id="{{ $activeBooking->car_id ?? '' }}" data-start-date="{{ $activeBooking->start_date->format('Y-m-d') ?? '' }}" data-charge-type="{{ strtolower($activeBooking->charge_type ?? '') }}">
                                    <td>
                                        <div class="fw-medium">{{ $driver->name }}</div>
                                        <small class="text-muted">{{ $driver->phone }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $activeBooking->car->make_model }}</div>
                                        <small class="text-muted">{{ $activeBooking->car->registration_number }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ number_format($activeBooking->assigned_mileage) }} km</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $driver->total_weeks }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ number_format($driver->total_mileage) }} km</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ number_format($driver->average_weekly_mileage) }} km</span>
                                    </td>
                                    <td>
                                        <small>{{ $activeBooking->start_date->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.reports.index', $driver->id) : route('employee.drivers.reports.index', $driver->id)) }}" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No drivers with active bookings found. Weekly reports are only available for drivers with active bookings.
                </div>
            @endif
        </div>
    </div>
</div>

@if($drivers->count() > 0)
@push('scripts')
<script>
// Global filter variables for weekly reports
var weeklyChargeTypeFilter = '';
var weeklyDateFilter = '';

$.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
    if (settings.nTable.id !== 'driversWeeklyReportsTable') return true;
    
    var $row = $(settings.aoData[dataIndex].nTr);
    var chargeType = $row.attr('data-charge-type') || '';
    var startDate = $row.attr('data-start-date') || '';
    
    // Charge type filter
    if (weeklyChargeTypeFilter && chargeType !== weeklyChargeTypeFilter) return false;
    
    // Date filter
    if (weeklyDateFilter && startDate) {
        var rowDate = new Date(startDate);
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));
        
        if (weeklyDateFilter === 'today' && daysDiff !== 0) return false;
        if (weeklyDateFilter === 'week' && daysDiff > 7) return false;
        if (weeklyDateFilter === 'month' && daysDiff > 30) return false;
        if (weeklyDateFilter === 'year' && daysDiff > 365) return false;
    }
    
    return true;
});

$(document).ready(function() {
    var table = $('#driversWeeklyReportsTable').DataTable({
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
        order: [[6, 'desc']],
        columnDefs: [
            { orderable: false, targets: [7] },
            { targets: '_all', className: 'text-nowrap' }
        ],
        language: {
            search: "",
            searchPlaceholder: "Search drivers...",
            lengthMenu: "Show _MENU_",
            emptyTable: "No drivers with active bookings found.",
            paginate: {
                first: "<i class='bi bi-chevron-double-left'></i>",
                last: "<i class='bi bi-chevron-double-right'></i>",
                next: "<i class='bi bi-chevron-right'></i>",
                previous: "<i class='bi bi-chevron-left'></i>"
            }
        }
    });

    // Filter event handlers
    $('#chargeTypeFilterWeekly').on('change', function() {
        weeklyChargeTypeFilter = $(this).val();
        table.draw();
    });
    
    $('#dateFilterWeekly').on('change', function() {
        weeklyDateFilter = $(this).val();
        table.draw();
    });
    
    $('#clearFiltersWeekly').on('click', function() {
        weeklyChargeTypeFilter = '';
        weeklyDateFilter = '';
        $('#chargeTypeFilterWeekly').val('');
        $('#dateFilterWeekly').val('');
        table.draw();
    });
});
</script>
@endpush
@endif
@endsection

