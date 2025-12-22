@extends('layouts.app')

@section('title', 'Booking Details')
@section('page-title', 'Booking Details')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Bookings</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Booking Details</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center"
                        style="background-color: var(--card-bg);">
                        <h5 class="mb-0">Booking Information</h5>
                        <div>
                            @if($booking->status == 'active')
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.edit', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.edit', $booking->id) : route('employee.bookings.edit', $booking->id)) }}"
                                    class="btn btn-sm btn-outline-primary me-2" title="Edit Booking">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-success me-2" data-bs-toggle="modal"
                                    data-bs-target="#completeBookingModal" title="Complete Booking">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                                <form
                                    action="{{ auth()->user()->isAdmin() ? route('admin.bookings.cancel', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.cancel', $booking->id) : route('employee.bookings.cancel', $booking->id)) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Booking Number</label>
                                <div class="fw-medium">{{ $booking->booking_number ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Car</label>
                                <div class="fw-medium">
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $booking->car_id) : (auth()->user()->isManager() ? route('manager.cars.show', $booking->car_id) : route('employee.cars.show', $booking->car_id)) }}"
                                        class="text-decoration-none" style="color: var(--body-text);">
                                        {{ $booking->car->make_model }}
                                    </a>
                                </div>
                                <small class="text-muted">{{ $booking->car->registration_number }}</small>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Driver</label>
                                <div class="fw-medium">
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $booking->driver_id) : (auth()->user()->isManager() ? route('manager.drivers.show', $booking->driver_id) : route('employee.drivers.show', $booking->driver_id)) }}"
                                        class="text-decoration-none" style="color: var(--body-text);">
                                        {{ $booking->driver->name }}
                                    </a>
                                </div>
                                <small class="text-muted">{{ $booking->driver->phone }}</small>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Assigned Mileage</label>
                                <div class="fw-medium">{{ number_format($booking->assigned_mileage) }} km</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Charge Type</label>
                                <div>
                                    <span class="badge bg-info">{{ ucfirst($booking->charge_type) }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Charge Amount</label>
                                <div class="fw-medium">£{{ number_format($booking->charge_amount ?? 0, 2) }} per
                                    {{ $booking->charge_type }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Security Deposit</label>
                                <div class="fw-medium">£{{ number_format($booking->security_deposit, 2) }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Start Date</label>
                                <div class="fw-medium">{{ $booking->start_date->format('M d, Y') }}</div>
                            </div>
                            @if($booking->end_date)
                                <div class="col-md-6">
                                    <label class="small text-muted d-block mb-1">End Date</label>
                                    <div class="fw-medium">{{ $booking->end_date->format('M d, Y') }}</div>
                                </div>
                            @endif
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Status</label>
                                <div>
                                    @if($booking->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($booking->status == 'completed')
                                        <span class="badge bg-secondary">Completed</span>
                                    @else
                                        <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                </div>
                            </div>
                            @if($booking->notes)
                                <div class="col-12">
                                    <label class="small text-muted d-block mb-1">Notes</label>
                                    <div class="fw-medium">{{ $booking->notes }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($booking->status == 'active')
        <!-- Complete Booking Modal -->
        <div class="modal fade" id="completeBookingModal" tabindex="-1" aria-labelledby="completeBookingModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="completeBookingModalLabel">Complete Booking</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form
                        action="{{ auth()->user()->isAdmin() ? route('admin.bookings.complete', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.complete', $booking->id) : route('employee.bookings.complete', $booking->id)) }}"
                        method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date"
                                    name="end_date" value="{{ old('end_date', date('Y-m-d')) }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes"
                                    rows="3"
                                    placeholder="Any additional notes...">{{ old('notes', $booking->notes) }}</textarea>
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
    @endif
@endsection