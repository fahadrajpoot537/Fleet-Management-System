@extends('layouts.app')

@section('title', 'Complete Mileage Record')
@section('page-title', 'Complete Mileage Record - ' . $driver->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $driver->name }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Mileage Reports</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
            <h5 class="mb-0">Complete Mileage Record - {{ $driver->name }}</h5>
            @if($activeBooking)
                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.create', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.reports.create', $driver->id) : route('employee.drivers.reports.create', $driver->id)) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-2"></i>Add Weekly Report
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

            @if($activeBooking)
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm mb-3" style="background-color: var(--card-bg);">
                            <div class="card-body">
                                <h6 class="mb-3"><i class="bi bi-info-circle me-2"></i>Active Booking Information</h6>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="small text-muted d-block mb-1">Car</label>
                                        <div class="fw-medium">{{ $activeBooking->car->make_model }}</div>
                                        <small class="text-muted">{{ $activeBooking->car->registration_number }}</small>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small text-muted d-block mb-1">Assigned Mileage</label>
                                        <div class="fw-medium">{{ number_format($activeBooking->assigned_mileage) }} km</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small text-muted d-block mb-1">Start Date</label>
                                        <div class="fw-medium">{{ $activeBooking->start_date->format('M d, Y') }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small text-muted d-block mb-1">Charge Type</label>
                                        <div>
                                            <span class="badge bg-info">{{ ucfirst($activeBooking->charge_type) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Statistics -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center" style="background-color: var(--card-bg);">
                            <div class="card-body">
                                <i class="bi bi-calendar-week fs-1 text-primary mb-2"></i>
                                <h4 class="mb-0">{{ $totalWeeks }}</h4>
                                <small class="text-muted">Total Weeks</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center" style="background-color: var(--card-bg);">
                            <div class="card-body">
                                <i class="bi bi-speedometer2 fs-1 text-success mb-2"></i>
                                <h4 class="mb-0">{{ number_format($totalMileage) }} km</h4>
                                <small class="text-muted">Total Mileage Driven</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm text-center" style="background-color: var(--card-bg);">
                            <div class="card-body">
                                <i class="bi bi-graph-up fs-1 text-info mb-2"></i>
                                <h4 class="mb-0">{{ number_format($averageWeeklyMileage) }} km</h4>
                                <small class="text-muted">Average Weekly Mileage</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Weekly Reports Table -->
                <h6 class="mb-3"><i class="bi bi-list-ul me-2"></i>Weekly Mileage Reports</h6>
                <div class="table-responsive">
                    <table id="reportsTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Week #</th>
                                <th>Week Start</th>
                                <th>Week End</th>
                                <th>Car</th>
                                <th>Weekly Mileage</th>
                                <th>Cumulative Mileage</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $cumulativeMileage = $activeBooking->assigned_mileage;
                            @endphp
                            @foreach($reports as $index => $report)
                                @php
                                    $cumulativeMileage += $report->weekly_mileage;
                                @endphp
                                <tr data-week-start="{{ $report->week_start_date->format('Y-m-d') }}" data-week-end="{{ $report->week_end_date->format('Y-m-d') }}" data-mileage="{{ $report->weekly_mileage }}">
                                    <td>
                                        <span class="badge bg-secondary">Week {{ $index + 1 }}</span>
                                    </td>
                                    <td>
                                        <small>{{ $report->week_start_date->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <small>{{ $report->week_end_date->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <small>{{ $report->car->make_model }}</small>
                                        <br>
                                        <small class="text-muted">{{ $report->car->registration_number }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ number_format($report->weekly_mileage) }} km</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ number_format($cumulativeMileage) }} km</span>
                                    </td>
                                    <td>
                                        @if($report->notes)
                                            <small class="text-muted" title="{{ $report->notes }}">{{ Str::limit($report->notes, 30) }}</small>
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.edit', [$driver->id, $report->id]) : (auth()->user()->isManager() ? route('manager.drivers.reports.edit', [$driver->id, $report->id]) : route('employee.drivers.reports.edit', [$driver->id, $report->id])) }}" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.destroy', [$driver->id, $report->id]) : (auth()->user()->isManager() ? route('manager.drivers.reports.destroy', [$driver->id, $report->id]) : route('employee.drivers.reports.destroy', [$driver->id, $report->id])) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this report?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    This driver does not have an active booking. Weekly mileage reports are only available for active bookings.
                </div>
            @endif
        </div>
    </div>
</div>

@if($activeBooking && $reports->count() > 0)
@push('scripts')
<script>
$(document).ready(function() {
    // Custom filter functions
    var dateRangeFilter = '';
    var mileageFilter = '';
    
    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            if (settings.nTable.id !== 'reportsTable') {
                return true;
            }
            
            var row = $('#reportsTable').DataTable().row(dataIndex).node();
            var weekStart = $(row).data('week-start');
            var mileage = parseFloat($(row).data('mileage')) || 0;
            
            // Date range filter
            if (dateRangeFilter !== '' && dateRangeFilter !== 'all' && weekStart) {
                var rowDate = new Date(weekStart);
                var today = new Date();
                var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));
                
                if (dateRangeFilter === 'today' && daysDiff !== 0) return false;
                if (dateRangeFilter === 'week' && daysDiff > 7) return false;
                if (dateRangeFilter === 'month' && daysDiff > 30) return false;
                if (dateRangeFilter === 'year' && daysDiff > 365) return false;
            }
            
            // Mileage filter
            if (mileageFilter !== '' && mileageFilter !== 'all') {
                if (mileageFilter === 'low' && mileage >= 500) return false;
                if (mileageFilter === 'medium' && (mileage < 500 || mileage >= 1000)) return false;
                if (mileageFilter === 'high' && mileage < 1000) return false;
            }
            
            return true;
        }
    );

    var table = $('#reportsTable').DataTable({
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
        order: [[1, 'asc']], // Sort by Week Start Date
        columnDefs: [
            { orderable: false, targets: [7] }, // Disable sorting on Actions
            { targets: '_all', className: 'text-nowrap' } // Single line for all columns
        ],
        language: {
            search: "",
            searchPlaceholder: "Search reports...",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "No entries found",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: {
                first: "<i class='bi bi-chevron-double-left'></i>",
                last: "<i class='bi bi-chevron-double-right'></i>",
                next: "<i class='bi bi-chevron-right'></i>",
                previous: "<i class='bi bi-chevron-left'></i>"
            },
            emptyTable: "No mileage reports found. Add your first weekly report."
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"<"d-flex align-items-center flex-wrap"<l><"#filterDropdownContainer">>><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        initComplete: function() {
            var filterHtml = `
                <div class="d-flex gap-2 flex-wrap">
                    <select class="table-filter-dropdown" id="dateRangeFilter">
                        <option value="all">All Dates</option>
                        <option value="today">Today</option>
                        <option value="week">Last 7 Days</option>
                        <option value="month">Last 30 Days</option>
                        <option value="year">Last Year</option>
                    </select>
                    <select class="table-filter-dropdown" id="mileageFilter">
                        <option value="all">All Mileage</option>
                        <option value="low">Low (&lt; 500 km)</option>
                        <option value="medium">Medium (500-1000 km)</option>
                        <option value="high">High (&gt; 1000 km)</option>
                    </select>
                </div>
            `;
            $('#filterDropdownContainer').html(filterHtml);
            
            $('#dateRangeFilter').on('change', function() {
                dateRangeFilter = $(this).val();
                table.draw();
            });
            
            $('#mileageFilter').on('change', function() {
                mileageFilter = $(this).val();
                table.draw();
            });
        }
    });
});
</script>
@endpush
@endif
@endsection

