@extends('layouts.app')

@section('title', 'Driver Details')
@section('page-title', 'Driver Details')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Driver Details</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Driver Documents Gallery -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    @if($driver->images->count() > 0)
                        <!-- Main Image -->
                        <div class="position-relative" style="height: 400px; overflow: hidden; max-width: 100%;">
                            <img id="mainImage" 
                                 src="{{ asset('storage/' . $driver->images->first()->image_path) }}" 
                                 alt="{{ $driver->name }}" 
                                 class="w-100 h-100 img-fluid" 
                                 style="object-fit: cover; max-width: 100%; height: auto;">
                        </div>
                        
                        <!-- Thumbnail Gallery -->
                        @if($driver->images->count() > 1)
                            <div class="p-3 border-top" style="background-color: var(--card-bg);">
                                <div class="d-flex gap-2 overflow-auto" style="scrollbar-width: thin; max-width: 100%;">
                                    @foreach($driver->images as $image)
                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                             alt="Document Image" 
                                             class="thumbnail-image rounded cursor-pointer img-fluid" 
                                             style="width: 80px; height: 80px; min-width: 80px; object-fit: cover; border: 2px solid transparent; transition: all 0.2s ease; cursor: pointer; max-width: 100%; flex-shrink: 0;"
                                             data-main-src="{{ asset('storage/' . $image->image_path) }}"
                                             onmouseover="this.style.borderColor='var(--sidebar-active)'"
                                             onmouseout="this.style.borderColor='transparent'"
                                             onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}')">
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="d-flex align-items-center justify-content-center" style="height: 400px; background-color: var(--sidebar-hover);">
                            <div class="text-center">
                                <i class="bi bi-person-badge" style="font-size: 4rem; color: var(--body-text); opacity: 0.3;"></i>
                                <p class="text-muted mt-3">No document images available</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Driver Details -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">

    <div class="card-header border-bottom" style="background-color: var(--card-bg);">

        <!-- Row 1: Heading -->
        <h5 class="mb-2">Driver Information</h5>

        <!-- Row 2: Buttons -->
        <div class="d-flex align-items-center gap-2">

            @if(!$driver->activeBooking)
                <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create', ['driver_id' => $driver->id]) : (auth()->user()->isManager() ? route('manager.bookings.create', ['driver_id' => $driver->id]) : route('employee.bookings.create', ['driver_id' => $driver->id])) }}" 
                class="btn btn-sm btn-success" title="Assign Car">
                    <i class="bi bi-car-front"></i>
                </a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.swap-for-repair', $driver->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.swap-for-repair', $driver->activeBooking->id) : route('employee.bookings.swap-for-repair', $driver->activeBooking->id)) }}" 
                   class="btn btn-sm btn-warning me-2" 
                   title="Swap Car for Repair & Assign New Car">
                    <i class="bi bi-arrow-repeat"></i> Swap for Repair
                </a>
                <button type="button" 
                        class="btn btn-sm btn-success" 
                        title="Return Car / Complete Booking"
                        data-bs-toggle="modal" 
                        data-bs-target="#completeBookingModal">
                    <i class="bi bi-check-circle"></i> Return Car
                </button>
            @endif

            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.edit', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.edit', $driver->id) : route('employee.drivers.edit', $driver->id)) }}" 
            class="btn btn-sm btn-outline-primary" title="Edit Driver">
                <i class="bi bi-pencil"></i>
            </a>

        </div>
    </div>


                <div class="card-body">
                    <div class="mb-3">
                        <label class="small text-muted d-block mb-1">Name</label>
                        <div class="fw-semibold" style="font-size: 1.1rem;">{{ $driver->name }}</div>
                    </div>

                    <hr style="border-color: var(--sidebar-border);">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="small text-muted d-block mb-1">Phone Number</label>
                            <div class="fw-medium">{{ $driver->phone }}</div>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted d-block mb-1">Email Address</label>
                            <div class="fw-medium">{{ $driver->email }}</div>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted d-block mb-1">Insurance Number</label>
                            <div class="fw-medium">{{ $driver->insurance_number }}</div>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted d-block mb-1">Total Documents</label>
                            <div class="fw-medium">{{ $driver->images->count() }} document(s)</div>
                        </div>
                        <div class="col-12 mt-3">
                            @if($driver->activeBooking)
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.reports.index', $driver->id) : route('employee.drivers.reports.index', $driver->id)) }}" 
                               class="btn btn-sm btn-outline-info w-100 mb-2">
                                <i class="bi bi-file-earmark-text me-2"></i>View Weekly Mileage Reports
                            </a>
                            @endif
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" 
                               class="btn btn-sm btn-outline-primary w-100 mb-2">
                                <i class="bi bi-journal-text me-2"></i>View Ledger & Invoices
                            </a>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}" 
                               class="btn btn-sm btn-outline-success w-100">
                                <i class="bi bi-credit-card me-2"></i>View Receipts
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($driver->activeBooking)
<!-- Complete Booking Modal -->
<div class="modal fade" id="completeBookingModal" tabindex="-1" aria-labelledby="completeBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="completeBookingModalLabel">Return Car / Complete Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ auth()->user()->isAdmin() ? route('admin.bookings.complete', $driver->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.complete', $driver->activeBooking->id) : route('employee.bookings.complete', $driver->activeBooking->id)) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Car:</strong> {{ $driver->activeBooking->car->make_model }}<br>
                        <strong>Booking:</strong> {{ $driver->activeBooking->booking_number }}
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ old('end_date', date('Y-m-d')) }}"
                               min="{{ $driver->activeBooking->start_date->format('Y-m-d') }}"
                               required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Return date must be on or after the booking start date ({{ $driver->activeBooking->start_date->format('M d, Y') }}).</small>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3"
                                  placeholder="Any additional notes about the car return...">{{ old('notes', $driver->activeBooking->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Complete Booking & Return Car</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    function changeMainImage(src) {
        document.getElementById('mainImage').src = src;
    }
</script>
@endpush
@endsection

