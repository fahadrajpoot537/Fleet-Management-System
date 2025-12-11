@extends('layouts.app')

@section('title', 'Edit Ledger Entry')
@section('page-title', 'Edit Ledger Entry - ' . $driver->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $driver->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Ledger</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Entry</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Ledger Entry</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.update', [$driver->id, $ledgerEntry->id]) : (auth()->user()->isManager() ? route('manager.drivers.ledger.update', [$driver->id, $ledgerEntry->id]) : route('employee.drivers.ledger.update', [$driver->id, $ledgerEntry->id])) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="entry_type" class="form-label">Entry Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('entry_type') is-invalid @enderror" id="entry_type" name="entry_type" required>
                                    <option value="">Select Entry Type</option>
                                    <option value="charge" {{ old('entry_type', $ledgerEntry->entry_type) == 'charge' ? 'selected' : '' }}>Charge</option>
                                    <option value="payment" {{ old('entry_type', $ledgerEntry->entry_type) == 'payment' ? 'selected' : '' }}>Payment</option>
                                    <option value="adjustment" {{ old('entry_type', $ledgerEntry->entry_type) == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                                </select>
                                @error('entry_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="period_type" class="form-label">Period Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('period_type') is-invalid @enderror" id="period_type" name="period_type" required>
                                    <option value="">Select Period Type</option>
                                    <option value="weekly" {{ old('period_type', $ledgerEntry->period_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('period_type', $ledgerEntry->period_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                @error('period_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="period_start_date" class="form-label">Period Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('period_start_date') is-invalid @enderror" id="period_start_date" name="period_start_date" value="{{ old('period_start_date', $ledgerEntry->period_start_date->format('Y-m-d')) }}" required>
                                @error('period_start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="period_end_date" class="form-label">Period End Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('period_end_date') is-invalid @enderror" id="period_end_date" name="period_end_date" value="{{ old('period_end_date', $ledgerEntry->period_end_date->format('Y-m-d')) }}" required>
                                @error('period_end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description', $ledgerEntry->description) }}" required>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="debit" class="form-label">Debit Amount</label>
                                <input type="number" class="form-control @error('debit') is-invalid @enderror" id="debit" name="debit" value="{{ old('debit', $ledgerEntry->debit) }}" min="0" step="0.01" placeholder="0.00">
                                @error('debit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="credit" class="form-label">Credit Amount</label>
                                <input type="number" class="form-control @error('credit') is-invalid @enderror" id="credit" name="credit" value="{{ old('credit', $ledgerEntry->credit) }}" min="0" step="0.01" placeholder="0.00">
                                @error('credit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reference_number" class="form-label">Reference Number</label>
                                <input type="text" class="form-control @error('reference_number') is-invalid @enderror" id="reference_number" name="reference_number" value="{{ old('reference_number', $ledgerEntry->reference_number) }}">
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="booking_id" class="form-label">Booking <span class="text-muted">(Optional)</span></label>
                                @if($activeBooking)
                                    <select class="form-select @error('booking_id') is-invalid @enderror" id="booking_id" name="booking_id">
                                        <option value="">No Booking</option>
                                        <option value="{{ $activeBooking->id }}" {{ old('booking_id', $ledgerEntry->booking_id) == $activeBooking->id ? 'selected' : '' }}>
                                            {{ $activeBooking->booking_number }} - {{ $activeBooking->car->make_model }} (Active)
                                        </option>
                                        @foreach($bookings->where('id', '!=', $activeBooking->id) as $booking)
                                            <option value="{{ $booking->id }}" {{ old('booking_id', $ledgerEntry->booking_id) == $booking->id ? 'selected' : '' }}>
                                                {{ $booking->booking_number }} - {{ $booking->car->make_model }} ({{ ucfirst($booking->status) }})
                                            </option>
                                        @endforeach
                                    </select>
                                @elseif(isset($bookings) && $bookings->count() > 0)
                                    <select class="form-select @error('booking_id') is-invalid @enderror" id="booking_id" name="booking_id">
                                        <option value="">No Booking</option>
                                        @foreach($bookings as $booking)
                                            <option value="{{ $booking->id }}" {{ old('booking_id', $ledgerEntry->booking_id) == $booking->id ? 'selected' : '' }}>
                                                {{ $booking->booking_number }} - {{ $booking->car->make_model }} ({{ ucfirst($booking->status) }})
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" class="form-control" value="No bookings available" disabled>
                                    <input type="hidden" name="booking_id" value="{{ $ledgerEntry->booking_id }}">
                                @endif
                                @error('booking_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $ledgerEntry->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Entry</button>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

