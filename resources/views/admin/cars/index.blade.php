@extends('layouts.app')

@section('title', 'Cars')
@section('page-title', 'Cars Management')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Cars</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center"
                style="background-color: var(--card-bg);">
                <h5 class="mb-0">
                    @if(request('status'))
                        {{ ucfirst(request('status')) }} Cars
                    @elseif(request('expiry_type') == 'mot')
                        MOT Expiring Cars (Next 1 Month)
                    @elseif(request('expiry_type') == 'phv')
                        PHV Expiring Cars (Next 1 Month)
                    @elseif(request('expiry_type') == 'road_tax')
                        Road Tax Expiring Cars (Next 1 Month)
                    @else
                        All Cars
                    @endif
                </h5>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.create') : (auth()->user()->isManager() ? route('manager.cars.create') : route('employee.cars.create')) }}"
                    class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-2"></i>Add Car
                </a>
            </div>
            <div class="card-body">
                @if(request('expiry_type'))
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Note:</strong> Showing cars with
                        {{ strtoupper(request('expiry_type')) == 'ROAD_TAX' ? 'Road Tax' : strtoupper(request('expiry_type')) }}
                        expiring within the next 1 month.
                    </div>
                @endif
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
                <div class="row mb-3" id="carsFilterSection">
                    <div class="col-12">
                        <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded" style="background-color: var(--sidebar-hover);">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                                <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                            </div>
                            <select class="form-select form-select-sm" id="statusFilterCars" style="width: auto; min-width: 140px;">
                                <option value="">All Status</option>
                                <option value="available">Available</option>
                                <option value="rented">Rented</option>
                                <option value="repair">Repair</option>
                                <option value="sold">Sold</option>
                                <option value="rent_to_buy">Rent To Buy</option>
                            </select>
                            <select class="form-select form-select-sm" id="fuelTypeFilterCars" style="width: auto; min-width: 140px;">
                                <option value="">All Fuel Types</option>
                                <option value="petrol">Petrol</option>
                                <option value="diesel">Diesel</option>
                                <option value="electric">Electric</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                            <select class="form-select form-select-sm" id="seatingFilterCars" style="width: auto; min-width: 130px;">
                                <option value="">All Seating</option>
                                <option value="4">4 Seater</option>
                                <option value="5">5 Seater</option>
                                <option value="7">7 Seater</option>
                                <option value="8">8+ Seater</option>
                            </select>
                            <select class="form-select form-select-sm" id="dateFilterCars" style="width: auto; min-width: 130px;">
                                <option value="">All Dates</option>
                                <option value="today">Today</option>
                                <option value="week">Last 7 Days</option>
                                <option value="month">Last 30 Days</option>
                                <option value="year">Last Year</option>
                            </select>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersCars">
                                <i class="bi bi-x-circle me-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="carsTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Make & Model</th>
                                <th>Registration No.</th>
                                <th>Color</th>
                                <th>Year</th>
                                <th>Fuel Type</th>
                                <th>Seating</th>
                                <th>MOT</th>
                                <th>PHV</th>
                                <th>Road Tax</th>
                                @if(request('status') === 'repair')
                                    <th>Repair Reason</th>
                                @endif
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cars as $car)
                                <tr data-status="{{ strtolower($car->status ?? 'available') }}"
                                    data-fuel-type="{{ strtolower($car->fuel_type ?? '') }}"
                                    data-seating="{{ $car->seating_capacity ?? '' }}"
                                    data-created-date="{{ $car->created_at->format('Y-m-d') }}">
                                    <td>
                                        @if($car->images->count() > 0)
                                            <img src="{{ asset('storage/' . $car->images->first()->image_path) }}"
                                                alt="{{ $car->make_model }}" class="rounded img-fluid"
                                                style="width: 50px; height: 50px; object-fit: cover; max-width: 100%;"
                                                title="{{ $car->images->count() }} image(s)">
                                            @if($car->images->count() > 1)
                                                <small class="badge bg-primary position-absolute"
                                                    style="margin-top: -12px; margin-left: -8px; font-size: 0.65rem; padding: 0.2rem 0.4rem;">+{{ $car->images->count() - 1 }}</small>
                                            @endif
                                        @elseif($car->image)
                                            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make_model }}"
                                                class="rounded img-fluid"
                                                style="width: 50px; height: 50px; object-fit: cover; max-width: 100%;">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                style="width: 50px; height: 50px;">
                                                <i class="bi bi-car-front text-white" style="font-size: 1.2rem;"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $car->id) : (auth()->user()->isManager() ? route('manager.cars.show', $car->id) : route('employee.cars.show', $car->id)) }}"
                                            class="text-decoration-none fw-medium" style="color: var(--body-text);">
                                            {{ $car->make_model }}
                                        </a>
                                        @if($car->video)
                                            <small class="text-muted d-block mt-1"><i class="bi bi-play-circle"></i> Video</small>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $car->registration_number }}</small>
                                    </td>
                                    <td>
                                        @if($car->color)
                                            <span class="badge bg-secondary">{{ $car->color }}</span>
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $car->manufacturing_year }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($car->fuel_type) }}</span>
                                    </td>
                                    <td>
                                        <small>{{ $car->seating_capacity }}</small>
                                    </td>
                                    <td>
                                        @if($car->mot)
                                            @php
                                                $motExpiring = $car->mot->isBetween(now(), now()->addMonth());
                                            @endphp
                                            <small class="{{ $motExpiring ? 'text-warning fw-bold' : 'text-muted' }}">
                                                {{ $car->mot->format('M d, Y') }}
                                                @if($motExpiring)
                                                    <i class="bi bi-exclamation-triangle-fill" title="Expiring within 1 month"></i>
                                                @endif
                                            </small>
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($car->phv)
                                            @php
                                                $phvExpiring = $car->phv->isBetween(now(), now()->addMonth());
                                            @endphp
                                            <small class="{{ $phvExpiring ? 'text-warning fw-bold' : 'text-muted' }}">
                                                {{ $car->phv->format('M d, Y') }}
                                                @if($phvExpiring)
                                                    <i class="bi bi-exclamation-triangle-fill" title="Expiring within 1 month"></i>
                                                @endif
                                            </small>
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($car->road_tax)
                                            @php
                                                $roadTaxExpiring = $car->road_tax->isBetween(now(), now()->addMonth());
                                            @endphp
                                            <small class="{{ $roadTaxExpiring ? 'text-warning fw-bold' : 'text-muted' }}">
                                                {{ $car->road_tax->format('M d, Y') }}
                                                @if($roadTaxExpiring)
                                                    <i class="bi bi-exclamation-triangle-fill" title="Expiring within 1 month"></i>
                                                @endif
                                            </small>
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    @if(request('status') === 'repair')
                                        <td>
                                            @if($car->status_reason)
                                                <small class="text-muted">{{ Str::limit($car->status_reason, 80) }}</small>
                                                @if(strlen($car->status_reason) > 80)
                                                    <br><small class="text-muted" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $car->status_reason }}"><a href="#" class="text-decoration-none text-muted">view full</a></small>
                                                @endif
                                            @else
                                                <small class="text-muted fst-italic">No reason specified</small>
                                            @endif
                                        </td>
                                    @endif
                                    <td>
                                        <select class="form-select form-select-sm status-dropdown" data-car-id="{{ $car->id }}"
                                            style="min-width: 160px;">
                                            <option value="available" {{ $car->status == 'available' ? 'selected' : '' }}>
                                                Available</option>
                                            <option value="rented" {{ $car->status == 'rented' ? 'selected' : '' }}>Rented
                                            </option>
                                            <option value="repair" {{ $car->status == 'repair' ? 'selected' : '' }}>Repair
                                            </option>
                                            <option value="sold" {{ $car->status == 'sold' ? 'selected' : '' }}>Sold</option>
                                            <option value="rent_to_buy" {{ $car->status == 'rent_to_buy' ? 'selected' : '' }}>Rent To Buy</option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $car->id) : (auth()->user()->isManager() ? route('manager.cars.show', $car->id) : route('employee.cars.show', $car->id)) }}"
                                                class="btn btn-outline-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if($car->status == 'available' && !$car->activeBooking)
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create', ['car_id' => $car->id]) : (auth()->user()->isManager() ? route('manager.bookings.create', ['car_id' => $car->id]) : route('employee.bookings.create', ['car_id' => $car->id])) }}"
                                                    class="btn btn-outline-success" title="Assign Car">
                                                    <i class="bi bi-person-plus"></i>
                                                </a>
                                            @endif
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.edit', $car->id) : (auth()->user()->isManager() ? route('manager.cars.edit', $car->id) : route('employee.cars.edit', $car->id)) }}"
                                                class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form
                                                action="{{ auth()->user()->isAdmin() ? route('admin.cars.destroy', $car->id) : (auth()->user()->isManager() ? route('manager.cars.destroy', $car->id) : route('employee.cars.destroy', $car->id)) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this car?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="bi bi-car-front fs-1 text-muted d-block mb-2"></i>
                                        <p class="text-muted mb-0">No cars found. Add your first car to get started.</p>
                                    </td>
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
            // Global filter values
            var carsStatusFilter = '';
            var carsFuelFilter = '';
            var carsSeatingFilter = '';
            var carsDateFilter = '';

            // Custom filtering function
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                // Only apply to carsTable
                if (settings.nTable.id !== 'carsTable') {
                    return true;
                }

                var $row = $(settings.aoData[dataIndex].nTr);
                var status = $row.attr('data-status') || '';
                var fuelType = $row.attr('data-fuel-type') || '';
                var seating = $row.attr('data-seating') || '';
                var createdDate = $row.attr('data-created-date') || '';

                // Status filter
                if (carsStatusFilter && status !== carsStatusFilter) {
                    return false;
                }

                // Fuel type filter
                if (carsFuelFilter && fuelType !== carsFuelFilter) {
                    return false;
                }

                // Seating filter
                if (carsSeatingFilter) {
                    if (carsSeatingFilter === '8') {
                        if (parseInt(seating) < 8) return false;
                    } else if (seating !== carsSeatingFilter) {
                        return false;
                    }
                }

                // Date filter
                if (carsDateFilter && createdDate) {
                    var rowDate = new Date(createdDate);
                    var today = new Date();
                    today.setHours(0, 0, 0, 0);
                    rowDate.setHours(0, 0, 0, 0);
                    var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));

                    if (carsDateFilter === 'today' && daysDiff !== 0) return false;
                    if (carsDateFilter === 'week' && daysDiff > 7) return false;
                    if (carsDateFilter === 'month' && daysDiff > 30) return false;
                    if (carsDateFilter === 'year' && daysDiff > 365) return false;
                }

                return true;
            });

            $(document).ready(function () {
                // Initialize DataTable
                var table = $('#carsTable').DataTable({
                    pageLength: 15,
                    lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
                    order: [[4, 'desc']], // Sort by Year
                    columnDefs: [
                        { orderable: false, targets: [0, -1] } // Disable sorting on Image and Actions
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search cars...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No entries found",
                        infoFiltered: "(filtered from _MAX_ total entries)",
                        paginate: {
                            first: "<i class='bi bi-chevron-double-left'></i>",
                            last: "<i class='bi bi-chevron-double-right'></i>",
                            next: "<i class='bi bi-chevron-right'></i>",
                            previous: "<i class='bi bi-chevron-left'></i>"
                        }
                    },
                    dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
                });

                // Status Filter
                $('#statusFilterCars').on('change', function () {
                    carsStatusFilter = $(this).val();
                    table.draw();
                });

                // Fuel Type Filter
                $('#fuelTypeFilterCars').on('change', function () {
                    carsFuelFilter = $(this).val();
                    table.draw();
                });

                // Seating Filter
                $('#seatingFilterCars').on('change', function () {
                    carsSeatingFilter = $(this).val();
                    table.draw();
                });

                // Date Filter
                $('#dateFilterCars').on('change', function () {
                    carsDateFilter = $(this).val();
                    table.draw();
                });

                // Clear all filters
                $('#clearFiltersCars').on('click', function () {
                    carsStatusFilter = '';
                    carsFuelFilter = '';
                    carsSeatingFilter = '';
                    carsDateFilter = '';
                    $('#statusFilterCars').val('');
                    $('#fuelTypeFilterCars').val('');
                    $('#seatingFilterCars').val('');
                    $('#dateFilterCars').val('');
                    table.draw();
                });
            });

            // Status dropdown change handler - moved outside DataTable init for proper attachment
            $(document).on('change', '.status-dropdown', function () {
                console.log('Status dropdown changed!', $(this).data('car-id'));
                var carId = $(this).data('car-id');
                var newStatus = $(this).val();

                if (newStatus === 'repair') {
                    $('#carIdForRepair').val(carId);
                    $('#statusReasonModal').modal('show');
                } else {
                    updateCarStatus(carId, newStatus, '');
                }
            });

            // Repair reason submission
            $(document).on('click', '#submitRepairReason', function () {
                var carId = $('#carIdForRepair').val();
                var reason = $('#repairReason').val().trim();

                if (!reason) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Reason',
                        text: 'Please enter a reason for repair'
                    });
                    return;
                }

                updateCarStatus(carId, 'repair', reason);
                $('#statusReasonModal').modal('hide');
                $('#repairReason').val('');
            });

            function updateCarStatus(carId, status, reason) {
                console.log('Sending AJAX request:', { carId: carId, status: status, reason: reason });
                var url = '/admin/cars/' + carId + '/update-status';
                $.ajax({
                    url: url,
                    type: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    contentType: 'application/json',
                    data: JSON.stringify({
                        status: status,
                        status_reason: reason
                    }),
                    success: function (response) {
                        console.log('AJAX success:', response);
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            text: 'Car status updated successfully!',
                            timer: 1500,
                            didClose: function() {
                                location.reload();
                            }
                        });
                    },
                    error: function (xhr) {
                        console.log('AJAX error:', xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: 'Failed to update car status: ' + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : xhr.status + ' ' + xhr.statusText)
                        });
                    }
                });
            }
        </script>

        <!-- Repair Reason Modal -->
        <div class="modal fade" id="statusReasonModal" tabindex="-1" aria-labelledby="statusReasonModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusReasonModalLabel">
                            <i class="bi bi-tools me-2"></i>Enter Repair Reason
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="carIdForRepair" value="">
                        <input type="hidden" id="repairStatusSelect" value="">

                        <div class="mb-3">
                            <label for="repairReason" class="form-label">Repair Reason <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="repairReason" rows="4"
                                placeholder="Enter the reason for repair..." required></textarea>
                            <small class="text-muted">This will be stored in the database for reference.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="submitRepairReason">
                            <i class="bi bi-check-circle me-1"></i>Confirm Repair
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endpush
@endsection