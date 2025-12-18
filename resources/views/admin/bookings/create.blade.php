@extends('layouts.app')

@section('title', 'Assign Car to Driver')
@section('page-title', 'Assign Car to Driver')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Bookings</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Assign Car</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Assign Car to Driver</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.bookings.store') : (auth()->user()->isManager() ? route('manager.bookings.store') : route('employee.bookings.store')) }}" method="POST">
                        @csrf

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
                                                {{ (old('car_id', $car?->id) == $availableCar->id) ? 'selected' : '' }}>
                                            {{ $availableCar->make_model }} - {{ $availableCar->registration_number }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="driver_id" class="form-label">Select Driver <span class="text-danger">*</span></label>
                                <select class="form-select @error('driver_id') is-invalid @enderror" 
                                        id="driver_id" 
                                        name="driver_id" 
                                        required>
                                    <option value="">Select a Driver</option>
                                    @foreach($availableDrivers as $availableDriver)
                                        <option value="{{ $availableDriver->id }}" 
                                                {{ (old('driver_id', $driver?->id) == $availableDriver->id) ? 'selected' : '' }}>
                                            {{ $availableDriver->name }} - {{ $availableDriver->phone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('driver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="assigned_mileage" class="form-label">Mileage at Assignment <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('assigned_mileage') is-invalid @enderror" 
                                       id="assigned_mileage" 
                                       name="assigned_mileage" 
                                       value="{{ old('assigned_mileage') }}" 
                                       min="0"
                                       placeholder="0"
                                       required>
                                <small class="text-muted">Enter the current mileage of the car</small>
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
                                       value="{{ old('weekly_mileage_limit') }}" 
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
                                    <option value="weekly" {{ old('charge_type') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('charge_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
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
                                       value="{{ old('charge_amount') }}" 
                                       min="0"
                                       step="0.01"
                                       placeholder="0.00"
                                       required>
                                <small class="text-muted">Enter the charge amount per {{ old('charge_type', 'period') }}</small>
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
                                       value="{{ old('security_deposit') }}" 
                                       min="0"
                                       step="0.01"
                                       placeholder="0.00"
                                       required>
                                <small class="text-muted">Enter security deposit amount</small>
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
                                       value="{{ old('start_date', date('Y-m-d')) }}"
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
                                      placeholder="Any additional notes about this assignment...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Assign Car</button>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Car data for auto-fill
    const carData = {
        @foreach($availableCars as $availableCar)
            {{ $availableCar->id }}: {
                rentPrice: {{ $availableCar->rent_price ?? 0 }},
                chargeType: '{{ $availableCar->charge_type ?? 'weekly' }}'
            },
        @endforeach
    };
    
    const carSelect = document.getElementById('car_id');
    const chargeTypeSelect = document.getElementById('charge_type');
    const chargeAmountInput = document.getElementById('charge_amount');
    
    if (carSelect && chargeTypeSelect && chargeAmountInput) {
        carSelect.addEventListener('change', function() {
            const carId = this.value;
            
            if (carId && carData[carId]) {
                const car = carData[carId];
                
                // Auto-fill charge type
                if (car.chargeType) {
                    chargeTypeSelect.value = car.chargeType;
                }
                
                // Auto-fill rent price
                if (car.rentPrice > 0) {
                    chargeAmountInput.value = car.rentPrice.toFixed(2);
                }
            }
        });
        
        // Trigger on page load if car is pre-selected
        if (carSelect.value) {
            carSelect.dispatchEvent(new Event('change'));
        }
    }
});
</script>
@endpush
@endsection

