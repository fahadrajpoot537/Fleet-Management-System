@extends('layouts.app')

@section('title', 'Car Details')
@section('page-title', 'Car Details')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Cars</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Car Details</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Car Images Gallery -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    @if($car->images->count() > 0)
                        <!-- Main Image -->
                        <div class="position-relative" style="height: 400px; overflow: hidden;">
                            <img id="mainImage" 
                                 src="{{ asset('storage/' . $car->images->first()->image_path) }}" 
                                 alt="{{ $car->make_model }}" 
                                 class="w-100 h-100 img-fluid" 
                                 style="object-fit: cover; max-width: 100%;">
                        </div>
                        
                        <!-- Thumbnail Gallery -->
                        @if($car->images->count() > 1)
                            <div class="p-3 border-top" style="background-color: var(--card-bg);">
                                <div class="d-flex gap-2 overflow-auto" style="scrollbar-width: thin;">
                                    @foreach($car->images as $image)
                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                             alt="Car Image" 
                                             class="thumbnail-image rounded cursor-pointer img-fluid" 
                                             style="width: 80px; height: 80px; object-fit: cover; border: 2px solid transparent; transition: all 0.2s ease; max-width: 100%;"
                                             data-main-src="{{ asset('storage/' . $image->image_path) }}"
                                             onmouseover="this.style.borderColor='var(--sidebar-active)'"
                                             onmouseout="this.style.borderColor='transparent'"
                                             onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}')">
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @elseif($car->image)
                        <div class="position-relative" style="height: 400px; overflow: hidden;">
                            <img src="{{ asset('storage/' . $car->image) }}" 
                                 alt="{{ $car->make_model }}" 
                                 class="w-100 h-100 img-fluid" 
                                 style="object-fit: cover; max-width: 100%;">
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-center" style="height: 400px; background-color: var(--sidebar-hover);">
                            <div class="text-center">
                                <i class="bi bi-car-front" style="font-size: 4rem; color: var(--body-text); opacity: 0.3;"></i>
                                <p class="text-muted mt-3">No image available</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Video Section -->
            @if($car->video)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                        <h5 class="mb-0"><i class="bi bi-play-circle me-2"></i>Car Video</h5>
                    </div>
                    <div class="card-body p-0">
                        <video controls class="w-100" style="max-height: 500px;">
                            <source src="{{ asset('storage/' . $car->video) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            @endif
        </div>

        <!-- Car Details -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Car Information</h5>
                    <div>
                        @if($car->status == 'available' && !$car->activeBooking)
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create', ['car_id' => $car->id]) : (auth()->user()->isManager() ? route('manager.bookings.create', ['car_id' => $car->id]) : route('employee.bookings.create', ['car_id' => $car->id])) }}" 
                               class="btn btn-sm btn-success me-2" title="Assign Car">
                                <i class="bi bi-person-plus"></i> Assign Car
                            </a>
                        @elseif($car->activeBooking && $car->activeBooking->status == 'active')
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.swap-for-repair', $car->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.swap-for-repair', $car->activeBooking->id) : route('employee.bookings.swap-for-repair', $car->activeBooking->id)) }}" 
                               class="btn btn-sm btn-warning me-2" 
                               title="Swap Car for Repair & Assign New Car">
                                <i class="bi bi-arrow-repeat"></i> Swap for Repair
                            </a>
                            <button type="button" 
                                    class="btn btn-sm btn-success me-2" 
                                    title="Return Car / Complete Booking"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#completeBookingModal">
                                <i class="bi bi-check-circle"></i> Return Car
                            </button>
                        @endif
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.edit', $car->id) : (auth()->user()->isManager() ? route('manager.cars.edit', $car->id) : route('employee.cars.edit', $car->id)) }}" 
                           class="btn btn-sm btn-outline-primary" title="Edit Car">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="small text-muted d-block mb-1">Make & Model</label>
                        <div class="fw-semibold" style="font-size: 1.1rem;">{{ $car->make_model }}</div>
                    </div>

                    <hr style="border-color: var(--sidebar-border);">

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Registration Number</label>
                            <div class="fw-medium">{{ $car->registration_number }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Plate Number</label>
                            <div class="fw-medium">{{ $car->plate }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">VIN</label>
                            <div class="fw-medium small">{{ $car->vin }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Chassis Number</label>
                            <div class="fw-medium small">{{ $car->chassis_number }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Manufacturing Year</label>
                            <div class="fw-medium">{{ $car->manufacturing_year }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Color</label>
                            <div>
                                <span class="badge bg-secondary">{{ $car->color ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Fuel Type</label>
                            <div>
                                <span class="badge bg-info">{{ ucfirst($car->fuel_type) }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Seating Capacity</label>
                            <div class="fw-medium">{{ $car->seating_capacity }} Seats</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">MOT</label>
                            <div class="fw-medium">{{ $car->mot ? $car->mot->format('M d, Y') : 'N/A' }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">PHV</label>
                            <div class="fw-medium">{{ $car->phv ? $car->phv->format('M d, Y') : 'N/A' }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Road Tax</label>
                            <div class="fw-medium">{{ $car->road_tax ? $car->road_tax->format('M d, Y') : 'N/A' }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Status</label>
                            <div>
                                @if($car->status == 'available')
                                    <span class="badge bg-success">Available</span>
                                @elseif($car->status == 'rented')
                                    <span class="badge bg-warning">Rented</span>
                                @elseif($car->status == 'repair')
                                    <span class="badge bg-danger">Repair</span>
                                @else
                                    <span class="badge bg-secondary">Sold</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($car->notes)
                        <hr style="border-color: var(--sidebar-border);">
                        <div>
                            <label class="small text-muted d-block mb-1">Notes</label>
                            <p class="mb-0" style="font-size: 0.875rem;">{{ $car->notes }}</p>
                        </div>
                    @endif

                    <hr style="border-color: var(--sidebar-border);">

                    <div class="d-flex gap-2">
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" 
                           class="btn btn-secondary btn-sm flex-fill">
                            <i class="bi bi-arrow-left me-2"></i>Back to List
                        </a>
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.edit', $car->id) : (auth()->user()->isManager() ? route('manager.cars.edit', $car->id) : route('employee.cars.edit', $car->id)) }}" 
                           class="btn btn-primary btn-sm flex-fill">
                            <i class="bi bi-pencil me-2"></i>Edit Car
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h6 class="mb-0">Quick Info</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Total Images</span>
                        <span class="fw-medium">{{ $car->images->count() > 0 ? $car->images->count() : ($car->image ? 1 : 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Video Available</span>
                        <span class="fw-medium">
                            @if($car->video)
                                <i class="bi bi-check-circle text-success"></i> Yes
                            @else
                                <i class="bi bi-x-circle text-muted"></i> No
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Created</span>
                        <span class="fw-medium small">{{ $car->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Profit/Loss & Expenses -->
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
                    <h6 class="mb-0">Financial Summary</h6>
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.index', $car->id) : (auth()->user()->isManager() ? route('manager.cars.expenses.index', $car->id) : route('employee.cars.expenses.index', $car->id)) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-list-ul me-1"></i>Manage Expenses
                    </a>
                </div>
                <div class="card-body">
                    @php
                        $revenue = $car->getTotalRevenue();
                        $repairExpenses = $car->getTotalRepairExpenses();
                        $taxExpenses = $car->getTotalTaxExpenses();
                        $totalExpenses = $car->getTotalExpenses();
                        $profitLoss = $revenue - $totalExpenses;
                    @endphp
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Total Revenue</label>
                            <div class="fw-bold text-success">Rs. {{ number_format($revenue, 2) }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Total Expenses</label>
                            <div class="fw-bold text-danger">Rs. {{ number_format($totalExpenses, 2) }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Repair Expenses</label>
                            <div class="fw-medium text-danger">Rs. {{ number_format($repairExpenses, 2) }}</div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block mb-1">Tax Expenses</label>
                            <div class="fw-medium text-danger">Rs. {{ number_format($taxExpenses, 2) }}</div>
                        </div>
                        <div class="col-12">
                            <hr style="border-color: var(--sidebar-border);">
                            <label class="small text-muted d-block mb-1">Profit/Loss</label>
                            <div class="fw-bold" style="font-size: 1.2rem; color: {{ $profitLoss >= 0 ? 'var(--bs-success)' : 'var(--bs-danger)' }};">
                                Rs. {{ number_format($profitLoss, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($car->activeBooking && $car->activeBooking->status == 'active')
<!-- Complete Booking Modal -->
<div class="modal fade" id="completeBookingModal" tabindex="-1" aria-labelledby="completeBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="completeBookingModalLabel">Return Car / Complete Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ auth()->user()->isAdmin() ? route('admin.bookings.complete', $car->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.complete', $car->activeBooking->id) : route('employee.bookings.complete', $car->activeBooking->id)) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Driver:</strong> {{ $car->activeBooking->driver->name }}<br>
                        <strong>Booking:</strong> {{ $car->activeBooking->booking_number }}
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ old('end_date', date('Y-m-d')) }}"
                               min="{{ $car->activeBooking->start_date->format('Y-m-d') }}"
                               required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Return date must be on or after the booking start date ({{ $car->activeBooking->start_date->format('M d, Y') }}).</small>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3"
                                  placeholder="Any additional notes about the car return...">{{ old('notes', $car->activeBooking->notes) }}</textarea>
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
    function changeMainImage(imageSrc) {
        document.getElementById('mainImage').src = imageSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.thumbnail-image').forEach(function(img) {
            img.style.borderColor = 'transparent';
        });
        event.target.style.borderColor = 'var(--sidebar-active)';
    }

    // Set first thumbnail as active on load
    document.addEventListener('DOMContentLoaded', function() {
        const firstThumbnail = document.querySelector('.thumbnail-image');
        if (firstThumbnail) {
            firstThumbnail.style.borderColor = 'var(--sidebar-active)';
        }
    });
</script>

<style>
    .cursor-pointer {
        cursor: pointer;
    }
    
    .thumbnail-image:hover {
        transform: scale(1.05);
    }
</style>
@endpush
@endsection

