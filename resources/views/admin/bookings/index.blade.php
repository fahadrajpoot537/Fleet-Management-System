@extends('layouts.app')

@section('title', 'Bookings')
@section('page-title', 'Bookings Management')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Bookings</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
            <h5 class="mb-0">All Bookings</h5>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create') : (auth()->user()->isManager() ? route('manager.bookings.create') : route('employee.bookings.create')) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-2"></i>New Booking
            </a>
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
            <div class="row mb-3" id="bookingsFilterSection">
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded" style="background-color: var(--sidebar-hover);">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                            <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                        </div>
                        <select class="form-select form-select-sm" id="statusFilterBookings" style="width: auto; min-width: 130px;">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <select class="form-select form-select-sm" id="chargeTypeFilterBookings" style="width: auto; min-width: 140px;">
                            <option value="">All Charge Types</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                        <select class="form-select form-select-sm" id="dateFilterBookings" style="width: auto; min-width: 130px;">
                            <option value="">All Dates</option>
                            <option value="today">Today</option>
                            <option value="week">Last 7 Days</option>
                            <option value="month">Last 30 Days</option>
                            <option value="year">Last Year</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersBookings">
                            <i class="bi bi-x-circle me-1"></i>Clear
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="bookingsTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Booking #</th>
                            <th>Car</th>
                            <th>Driver</th>
                            <th>Assigned Mileage</th>
                            <th>Charge Type</th>
                            <th>Charge Amount</th>
                            <th>Security Deposit</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr data-status="{{ strtolower($booking->status ?? 'active') }}" data-car-id="{{ $booking->car_id }}" data-driver-id="{{ $booking->driver_id }}" data-start-date="{{ $booking->start_date->format('Y-m-d') }}" data-charge-type="{{ strtolower($booking->charge_type ?? '') }}">
                                <td>
                                    <span class="fw-semibold">{{ $booking->booking_number ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $booking->car_id) : (auth()->user()->isManager() ? route('manager.cars.show', $booking->car_id) : route('employee.cars.show', $booking->car_id)) }}" 
                                       class="text-decoration-none fw-medium" 
                                       style="color: var(--body-text);">
                                        {{ $booking->car->make_model }}
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $booking->car->registration_number }}</small>
                                </td>
                                <td>
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $booking->driver_id) : (auth()->user()->isManager() ? route('manager.drivers.show', $booking->driver_id) : route('employee.drivers.show', $booking->driver_id)) }}" 
                                       class="text-decoration-none fw-medium" 
                                       style="color: var(--body-text);">
                                        {{ $booking->driver->name }}
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $booking->driver->phone }}</small>
                                </td>
                                <td>
                                    <small>{{ number_format($booking->assigned_mileage) }} km</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($booking->charge_type) }}</span>
                                </td>
                                <td>
                                    <small>Rs. {{ number_format($booking->charge_amount ?? 0, 2) }}</small>
                                    <br>
                                    <small class="text-muted">per {{ $booking->charge_type }}</small>
                                </td>
                                <td>
                                    <small>Rs. {{ number_format($booking->security_deposit, 2) }}</small>
                                </td>
                                <td>
                                    <small>{{ $booking->start_date->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    @if($booking->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($booking->status == 'completed')
                                        <span class="badge bg-secondary">Completed</span>
                                    @else
                                        <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.show', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.show', $booking->id) : route('employee.bookings.show', $booking->id)) }}" 
                                           class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($booking->status == 'active')
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.edit', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.edit', $booking->id) : route('employee.bookings.edit', $booking->id)) }}" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        @if($booking->status == 'active')
                                            <button type="button" 
                                                    class="btn btn-outline-success" 
                                                    title="Complete Booking"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#completeBookingModal"
                                                    data-booking-id="{{ $booking->id }}"
                                                    data-booking-start-date="{{ $booking->start_date->format('Y-m-d') }}"
                                                    data-complete-url="{{ auth()->user()->isAdmin() ? route('admin.bookings.complete', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.complete', $booking->id) : route('employee.bookings.complete', $booking->id)) }}">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                            <form action="{{ auth()->user()->isAdmin() ? route('admin.bookings.cancel', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.cancel', $booking->id) : route('employee.bookings.cancel', $booking->id)) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger" title="Cancel Booking">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Complete Booking Modal -->
<div class="modal fade" id="completeBookingModal" tabindex="-1" aria-labelledby="completeBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="completeBookingModalLabel">Complete Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="completeBookingForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ old('end_date', date('Y-m-d')) }}"
                               required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">End date must be on or after the booking start date.</small>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3"
                                  placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Complete Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Handle complete booking modal
    $('#completeBookingModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var bookingId = button.data('booking-id');
        var bookingStartDate = button.data('booking-start-date');
        var completeUrl = button.data('complete-url');
        
        var modal = $(this);
        modal.find('#completeBookingForm').attr('action', completeUrl);
        modal.find('#end_date').attr('min', bookingStartDate);
        modal.find('#end_date').val('');
        modal.find('#notes').val('');
    });

    // Global filter variables for bookings
    var bookingsStatusFilter = '';
    var bookingsChargeTypeFilter = '';
    var bookingsDateFilter = '';
    
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        if (settings.nTable.id !== 'bookingsTable') return true;
        
        var $row = $(settings.aoData[dataIndex].nTr);
        var status = $row.attr('data-status') || '';
        var chargeType = $row.attr('data-charge-type') || '';
        var startDate = $row.attr('data-start-date') || '';
        
        // Status filter
        if (bookingsStatusFilter && status !== bookingsStatusFilter) return false;
        
        // Charge type filter
        if (bookingsChargeTypeFilter && chargeType !== bookingsChargeTypeFilter) return false;
        
        // Date filter
        if (bookingsDateFilter && startDate) {
            var rowDate = new Date(startDate);
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));
            
            if (bookingsDateFilter === 'today' && daysDiff !== 0) return false;
            if (bookingsDateFilter === 'week' && daysDiff > 7) return false;
            if (bookingsDateFilter === 'month' && daysDiff > 30) return false;
            if (bookingsDateFilter === 'year' && daysDiff > 365) return false;
        }
        
        return true;
    });

    var table = $('#bookingsTable').DataTable({
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
        order: [[7, 'desc']],
        columnDefs: [
            { orderable: false, targets: [9] },
            { targets: '_all', className: 'text-nowrap' }
        ],
        language: {
            search: "",
            searchPlaceholder: "Search bookings...",
            lengthMenu: "Show _MENU_",
            emptyTable: "No bookings found.",
            paginate: {
                first: "<i class='bi bi-chevron-double-left'></i>",
                last: "<i class='bi bi-chevron-double-right'></i>",
                next: "<i class='bi bi-chevron-right'></i>",
                previous: "<i class='bi bi-chevron-left'></i>"
            }
        }
    });

    // Filter event handlers
    $('#statusFilterBookings').on('change', function() {
        bookingsStatusFilter = $(this).val();
        table.draw();
    });
    
    $('#chargeTypeFilterBookings').on('change', function() {
        bookingsChargeTypeFilter = $(this).val();
        table.draw();
    });
    
    $('#dateFilterBookings').on('change', function() {
        bookingsDateFilter = $(this).val();
        table.draw();
    });
    
    $('#clearFiltersBookings').on('click', function() {
        bookingsStatusFilter = '';
        bookingsChargeTypeFilter = '';
        bookingsDateFilter = '';
        $('#statusFilterBookings').val('');
        $('#chargeTypeFilterBookings').val('');
        $('#dateFilterBookings').val('');
        table.draw();
    });
});
</script>
@endpush
@endsection

