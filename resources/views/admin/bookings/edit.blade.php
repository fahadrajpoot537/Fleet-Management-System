@extends('layouts.app')

@section('title', 'Edit Booking')
@section('page-title', 'Edit Booking')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Bookings</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Booking</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Booking</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.bookings.update', $booking->id) : (auth()->user()->isManager() ? route('manager.bookings.update', $booking->id) : route('employee.bookings.update', $booking->id)) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="car_id" class="form-label">Select Car <span class="text-danger">*</span></label>
                                <select class="form-select @error('car_id') is-invalid @enderror" 
                                        id="car_id" 
                                        name="car_id" 
                                        required>
                                    <option value="">Select a Car</option>
                                    @foreach($availableCars as $availableCar)
                                        <option value="{{ $availableCar->id }}" 
                                                {{ (old('car_id', $booking->car_id) == $availableCar->id) ? 'selected' : '' }}>
                                            {{ $availableCar->make_model }} - {{ $availableCar->registration_number }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Driver</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ $booking->driver->name }} - {{ $booking->driver->phone }}"
                                       disabled>
                                <small class="text-muted">Driver cannot be changed</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="assigned_mileage" class="form-label">Mileage at Assignment <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('assigned_mileage') is-invalid @enderror" 
                                       id="assigned_mileage" 
                                       name="assigned_mileage" 
                                       value="{{ old('assigned_mileage', $booking->assigned_mileage) }}" 
                                       min="0"
                                       placeholder="0"
                                       required>
                                @error('assigned_mileage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="weekly_mileage_limit" class="form-label">Weekly Mileage Limit</label>
                                <input type="number" 
                                       class="form-control @error('weekly_mileage_limit') is-invalid @enderror" 
                                       id="weekly_mileage_limit" 
                                       name="weekly_mileage_limit" 
                                       value="{{ old('weekly_mileage_limit', $booking->weekly_mileage_limit) }}" 
                                       min="0"
                                       placeholder="e.g., 1000">
                                <small class="text-muted">Enter weekly mileage limit (extra miles charged at £0.25 per mile)</small>
                                @error('weekly_mileage_limit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="charge_type" class="form-label">Charge Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('charge_type') is-invalid @enderror" 
                                        id="charge_type" 
                                        name="charge_type" 
                                        required>
                                    <option value="">Select Charge Type</option>
                                    <option value="weekly" {{ old('charge_type', $booking->charge_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('charge_type', $booking->charge_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                @error('charge_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="charge_amount" class="form-label">Charge Amount <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('charge_amount') is-invalid @enderror" 
                                       id="charge_amount" 
                                       name="charge_amount" 
                                       value="{{ old('charge_amount', $booking->charge_amount) }}" 
                                       min="0"
                                       step="0.01"
                                       placeholder="0.00"
                                       required>
                                <small class="text-muted">Enter the charge amount per {{ old('charge_type', $booking->charge_type) }}</small>
                                @error('charge_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="security_deposit" class="form-label">Security Deposit <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('security_deposit') is-invalid @enderror" 
                                       id="security_deposit" 
                                       name="security_deposit" 
                                       value="{{ old('security_deposit', $booking->security_deposit) }}" 
                                       min="0"
                                       step="0.01"
                                       placeholder="0.00"
                                       required>
                                @error('security_deposit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" 
                                       name="start_date" 
                                       value="{{ old('start_date', $booking->start_date->format('Y-m-d')) }}"
                                       required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3"
                                      placeholder="Any additional notes about this assignment...">{{ old('notes', $booking->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Booking</button>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

