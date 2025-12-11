@extends('layouts.app')

@section('title', 'Drivers')
@section('page-title', 'Drivers Management')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Drivers</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
            <h5 class="mb-0">All Drivers</h5>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.create') : (auth()->user()->isManager() ? route('manager.drivers.create') : route('employee.drivers.create')) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-2"></i>Add Driver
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

            <div class="table-responsive">
                <table id="driversTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Documents</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Insurance Number</th>
                            <th>Total Invoice</th>
                            <th>Paid Balance</th>
                            <th>Remaining Balance</th>
                            <th>Total Penalty</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($drivers as $driver)
                            <tr data-has-booking="{{ $driver->activeBooking ? 'true' : 'false' }}" data-created-date="{{ $driver->created_at->format('Y-m-d') }}">
                                <td>
                                    @if($driver->images->count() > 0)
                                        <img src="{{ asset('storage/' . $driver->images->first()->image_path) }}" 
                                             alt="{{ $driver->name }}" 
                                             class="rounded img-fluid" 
                                             style="width: 50px; height: 50px; object-fit: cover; max-width: 100%;"
                                             title="{{ $driver->images->count() }} document(s)">
                                        @if($driver->images->count() > 1)
                                            <small class="badge bg-primary position-absolute" style="margin-top: -12px; margin-left: -8px; font-size: 0.65rem; padding: 0.2rem 0.4rem;">+{{ $driver->images->count() - 1 }}</small>
                                        @endif
                                    @else
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-person-badge text-white" style="font-size: 1.2rem;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}" 
                                       class="text-decoration-none fw-medium" 
                                       style="color: var(--body-text);">
                                        {{ $driver->name }}
                                    </a>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $driver->phone }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $driver->email }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $driver->insurance_number }}</small>
                                </td>
                                <td class="text-end">
                                    @php
                                        $totalInvoice = $driver->getAllInvoicesTotal();
                                    @endphp
                                    <span class="fw-medium">
                                        Rs. {{ number_format($totalInvoice, 2) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @php
                                        $paidBalance = $driver->getTotalPaidAmount();
                                    @endphp
                                    <span class="fw-medium text-success">
                                        Rs. {{ number_format($paidBalance, 2) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @php
                                        $remainingBalance = $driver->getRemainingBalance();
                                    @endphp
                                    <span class="fw-medium" style="color: {{ $remainingBalance > 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                        Rs. {{ number_format($remainingBalance, 2) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @php
                                        $totalPenalty = $driver->getTotalPenaltyAmount();
                                    @endphp
                                    @if($totalPenalty > 0)
                                        <span class="fw-medium text-danger">
                                            Rs. {{ number_format($totalPenalty, 2) }}
                                        </span>
                                    @else
                                        <span class="text-muted">Rs. 0.00</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(!$driver->activeBooking)
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create', ['driver_id' => $driver->id]) : (auth()->user()->isManager() ? route('manager.bookings.create', ['driver_id' => $driver->id]) : route('employee.bookings.create', ['driver_id' => $driver->id])) }}" 
                                               class="btn btn-outline-success" 
                                               title="Assign Car">
                                                <i class="bi bi-car-front"></i>
                                            </a>
                                        @endif
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.edit', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.edit', $driver->id) : route('employee.drivers.edit', $driver->id)) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.destroy', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.destroy', $driver->id) : route('employee.drivers.destroy', $driver->id)) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this driver?');">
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

        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Custom filter functions
    var bookingFilter = '';
    var dateRangeFilter = '';
    
    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            if (settings.nTable.id !== 'driversTable') {
                return true;
            }
            
            var row = $('#driversTable').DataTable().row(dataIndex).node();
            var hasBooking = $(row).data('has-booking');
            var createdDate = $(row).data('created-date');
            
            // Booking filter
            if (bookingFilter !== '' && bookingFilter !== 'all') {
                if (bookingFilter === 'with-booking' && hasBooking !== true) {
                    return false;
                } else if (bookingFilter === 'without-booking' && hasBooking !== false) {
                    return false;
                }
            }
            
            // Date range filter
            if (dateRangeFilter !== '' && dateRangeFilter !== 'all' && createdDate) {
                var rowDate = new Date(createdDate);
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                rowDate.setHours(0, 0, 0, 0);
                var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));
                
                if (dateRangeFilter === 'today' && daysDiff !== 0) return false;
                if (dateRangeFilter === 'week' && daysDiff > 7) return false;
                if (dateRangeFilter === 'month' && daysDiff > 30) return false;
                if (dateRangeFilter === 'year' && daysDiff > 365) return false;
            }
            
            return true;
        }
    );

    // Initialize DataTable
    var table = $('#driversTable').DataTable({
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
        order: [[1, 'asc']], // Sort by Name
        columnDefs: [
            { orderable: false, targets: [0, 9] }, // Disable sorting on Documents and Actions
            { targets: '_all', className: 'text-nowrap' } // Single line for all columns
        ],
        language: {
            search: "",
            searchPlaceholder: "Search drivers...",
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
            emptyTable: "No drivers found. Add your first driver to get started."
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"<"d-flex align-items-center flex-wrap"<l><"#filterDropdownContainer">>><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        initComplete: function() {
            // Add filter dropdowns
            var filterContainer = $('#filterDropdownContainer');
            filterContainer.html(
                '<div class="d-flex gap-2 flex-wrap">' +
                '<select class="table-filter-dropdown" id="bookingFilter">' +
                '<option value="all">All Drivers</option>' +
                '<option value="with-booking">With Booking</option>' +
                '<option value="without-booking">Without Booking</option>' +
                '</select>' +
                '<select class="table-filter-dropdown" id="dateRangeFilter">' +
                '<option value="all">All Dates</option>' +
                '<option value="today">Today</option>' +
                '<option value="week">Last 7 Days</option>' +
                '<option value="month">Last 30 Days</option>' +
                '<option value="year">Last Year</option>' +
                '</select>' +
                '</div>'
            );
            
            $('#bookingFilter').on('change', function() {
                bookingFilter = $(this).val();
                table.draw();
            });
            
            $('#dateRangeFilter').on('change', function() {
                dateRangeFilter = $(this).val();
                table.draw();
            });
        }
    });
});
</script>
@endpush
@endsection

