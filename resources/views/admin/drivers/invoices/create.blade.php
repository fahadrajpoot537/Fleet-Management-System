@extends('layouts.app')

@section('title', 'Create Invoice')
@section('page-title', 'Create Invoice' . ($parentInvoice ? ' (Sub-Invoice)' : '') . ($driver ? ' - ' . $driver->name : ''))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    @if($driver)
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $driver->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Ledger</a>
    </li>
    @endif
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Create Invoice</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Create Invoice{{ $parentInvoice ? ' (Sub-Invoice for ' . $parentInvoice->invoice_number . ')' : '' }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.store', $driver ? $driver->id : ($parentInvoice ? $parentInvoice->driver_id : 1)) : (auth()->user()->isManager() ? route('manager.drivers.invoices.store', $driver ? $driver->id : ($parentInvoice ? $parentInvoice->driver_id : 1)) : route('employee.drivers.invoices.store', $driver ? $driver->id : ($parentInvoice ? $parentInvoice->driver_id : 1))) }}" method="POST" id="invoiceForm">
                        @csrf
                        
                        @if($parentInvoice)
                            <input type="hidden" name="parent_invoice_id" value="{{ $parentInvoice->id }}">
                            <div class="alert alert-info mb-3">
                                <strong>Parent Invoice:</strong> {{ $parentInvoice->invoice_number }} - Amount: {{ number_format($parentInvoice->total_amount, 2) }}
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="invoice_type" class="form-label">Bill To <span class="text-danger">*</span></label>
                                <select class="form-select @error('invoice_type') is-invalid @enderror" id="invoice_type" name="invoice_type" required>
                                    <option value="driver" {{ old('invoice_type', $parentInvoice ? 'driver' : 'driver') == 'driver' ? 'selected' : '' }}>Driver</option>
                                    <option value="maintenance" {{ old('invoice_type') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="insurance_company" {{ old('invoice_type') == 'insurance_company' ? 'selected' : '' }}>Insurance Company</option>
                                </select>
                                @error('invoice_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" id="invoice_date" name="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                                @error('invoice_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Default: Today's date</small>
                            </div>
                        </div>

                        <div class="row" id="driverSelectionRow" style="display: {{ old('invoice_type', $parentInvoice ? 'driver' : '') == 'driver' ? 'flex' : 'none' }};">
                            <div class="col-md-12 mb-3">
                                <label for="driver_id" class="form-label">Select Driver <span class="text-danger">*</span></label>
                                <select class="form-select @error('driver_id') is-invalid @enderror" id="driver_id" name="driver_id">
                                    <option value="">Search and select driver...</option>
                                    @foreach($drivers as $drv)
                                        <option value="{{ $drv->id }}" {{ old('driver_id', $driver->id ?? '') == $drv->id ? 'selected' : '' }}>
                                            {{ $drv->name }} - {{ $drv->phone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('driver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="car_id" class="form-label">Select Car</label>
                                <select class="form-select @error('car_id') is-invalid @enderror" id="car_id" name="car_id">
                                    <option value="">Search and select car...</option>
                                    @foreach($cars as $car)
                                        <option value="{{ $car->id }}" {{ old('car_id', $activeBooking->car_id ?? '') == $car->id ? 'selected' : '' }}>
                                            {{ $car->make_model }} - {{ $car->registration_number }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="challan_number" class="form-label">PCN/Challan Number</label>
                                <input type="text" class="form-control @error('challan_number') is-invalid @enderror" id="challan_number" name="challan_number" value="{{ old('challan_number') }}" placeholder="Enter challan number">
                                @error('challan_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Weekly Mileage Section (only for driver invoices) -->
                        <div class="row" id="weeklyMileageRow" style="display: {{ old('invoice_type', 'driver') == 'driver' ? 'flex' : 'none' }};">
                            <div class="col-md-6 mb-3">
                                <label for="weekly_mileage" class="form-label">Weekly Mileage (miles)</label>
                                <input type="number" 
                                       class="form-control @error('weekly_mileage') is-invalid @enderror" 
                                       id="weekly_mileage" 
                                       name="weekly_mileage" 
                                       value="{{ old('weekly_mileage') }}" 
                                       min="0"
                                       step="1"
                                       placeholder="Enter weekly mileage"
                                       oninput="handleMileageInput()">
                                @error('weekly_mileage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Enter the total mileage driven for this week. Penalty will be calculated automatically if limit is exceeded.</small>
                                <div id="mileageLimitInfo" class="mt-2" style="display: none;">
                                    <small class="text-info">
                                        <i class="bi bi-info-circle"></i> 
                                        <span id="mileageLimitText"></span>
                                    </small>
                                </div>
                                <div id="mileagePenaltyInfo" class="mt-2" style="display: none;">
                                    <small class="text-warning">
                                        <i class="bi bi-exclamation-triangle"></i> 
                                        <span id="mileagePenaltyText"></span>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="subtotal" class="form-label">Amount <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('subtotal') is-invalid @enderror" id="subtotal" name="subtotal" value="{{ old('subtotal', $activeBooking->charge_amount ?? '') }}" min="0" step="0.01" placeholder="0.00" required oninput="calculateTotal()">
                                @error('subtotal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Enter invoice amount</small>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="vat_checkbox" name="vat_checkbox" {{ old('vat_checkbox') ? 'checked' : '' }} onchange="toggleVATField()">
                                    <label class="form-check-label" for="vat_checkbox">
                                        Add VAT
                                    </label>
                                </div>
                                <div id="vat_field_container" style="display: {{ old('vat_checkbox') ? 'block' : 'none' }};">
                                    <label for="vat_percentage" class="form-label">VAT Percentage</label>
                                    <input type="number" class="form-control @error('vat_percentage') is-invalid @enderror" id="vat_percentage" name="vat_percentage" value="{{ old('vat_percentage', 0) }}" min="0" max="100" step="0.01" placeholder="0.00" oninput="calculateTotal()">
                                    @error('vat_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <input type="hidden" id="tax" name="tax" value="0">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="discount" class="form-label">Discount</label>
                                <input type="number" class="form-control @error('discount') is-invalid @enderror" id="discount" name="discount" value="{{ old('discount', 0) }}" min="0" step="0.01" placeholder="0.00" oninput="calculateTotal()">
                                @error('discount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Penalties Section -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Penalties</h6>
                                <button type="button" class="btn btn-sm btn-success" id="addPenaltyBtn">
                                    <i class="bi bi-plus-circle me-1"></i>Add Penalty
                                </button>
                            </div>
                            <div id="penaltiesContainer">
                                <!-- Penalties will be added here dynamically -->
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="sent" {{ old('status', 'sent') == 'sent' ? 'selected' : '' }}>Sent</option>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="overdue" {{ old('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Default: Sent</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}" required>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Default: 7 days from today. Can be set to past date for back-dated invoices.</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Real-time Invoice Summary Table -->
                        <div class="card mt-4" id="invoiceSummaryCard" style="display: none;">
                            <div class="card-header" style="background-color: var(--card-bg);">
                                <h6 class="mb-0">Invoice Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Description</th>
                                                <th class="text-end">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="summaryTableBody">
                                            <!-- Summary rows will be added here -->
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Total Amount</th>
                                                <th class="text-end" id="totalAmountDisplay">0.00</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Create Invoice</button>
                            @if($driver)
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" class="btn btn-secondary">Cancel</a>
                            @else
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" class="btn btn-secondary">Cancel</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
let penaltyIndex = 0;

// Wait for jQuery and Select2 to be available
if (typeof jQuery !== 'undefined') {
    jQuery(document).ready(function($) {
        // Initialize Select2 for driver selection
        if ($('#driver_id').length) {
            $('#driver_id').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search and select driver...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#driverSelectionRow').parent()
            });
        }

        // Initialize Select2 for car selection
        if ($('#car_id').length) {
            $('#car_id').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search and select car...',
                allowClear: true,
                width: '100%'
            });
        }

        // Show/hide driver selection and weekly mileage based on invoice type
        $('#invoice_type').on('change', function() {
            const driverRow = $('#driverSelectionRow');
            const mileageRow = $('#weeklyMileageRow');
            const driverSelect = $('#driver_id');
            
            if ($(this).val() === 'driver') {
                driverRow.show();
                mileageRow.show();
                driverSelect.prop('required', true);
            } else {
                driverRow.hide();
                mileageRow.hide();
                driverSelect.prop('required', false);
                driverSelect.val(null).trigger('change');
            }
            if (typeof calculateTotal === 'function') {
                calculateTotal();
            }
        });

        // Load booking info when driver/car is selected
        $('#driver_id, #car_id').on('change', function() {
            loadBookingInfo();
        });

        // Initial load
        if ($('#invoice_type').val() === 'driver') {
            loadBookingInfo();
        }
    });
}

// Add penalty field
document.getElementById('addPenaltyBtn').addEventListener('click', function() {
    addPenaltyField();
});

function addPenaltyField() {
    const container = document.getElementById('penaltiesContainer');
    const penaltyDiv = document.createElement('div');
    penaltyDiv.className = 'row mb-2 penalty-row';
    penaltyDiv.dataset.index = penaltyIndex;
    
    penaltyDiv.innerHTML = `
        <div class="col-md-5">
            <input type="number" class="form-control penalty-amount" name="penalties[${penaltyIndex}][amount]" min="0" step="0.01" placeholder="Amount" oninput="calculateTotal()" required>
        </div>
        <div class="col-md-6">
            <input type="text" class="form-control penalty-reason" name="penalties[${penaltyIndex}][reason]" placeholder="Reason" maxlength="500">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-danger remove-penalty" onclick="removePenalty(${penaltyIndex})">
                <i class="bi bi-x-circle"></i>
            </button>
        </div>
    `;
    
    container.appendChild(penaltyDiv);
    penaltyIndex++;
    calculateTotal();
}

function removePenalty(index) {
    const row = document.querySelector(`.penalty-row[data-index="${index}"]`);
    if (row) {
        row.remove();
        calculateTotal();
    }
}

function toggleVATField() {
    const checkbox = document.getElementById('vat_checkbox');
    const container = document.getElementById('vat_field_container');
    const vatPercentage = document.getElementById('vat_percentage');
    
    if (checkbox.checked) {
        container.style.display = 'block';
        vatPercentage.value = vatPercentage.value || '0';
    } else {
        container.style.display = 'none';
        vatPercentage.value = '0';
    }
    calculateTotal();
}

// Load booking info to get weekly mileage limit AND auto-fill car/rent
function loadBookingInfo() {
    const driverId = $('#driver_id').val();
    const carId = $('#car_id').val();
    const invoiceType = $('#invoice_type').val();
    
    if (invoiceType === 'driver' && driverId) {
        // Fetch booking info via AJAX
        $.ajax({
            url: '/admin/drivers/' + driverId + '/invoices/booking-info',
            method: 'GET',
            data: { car_id: carId },
            success: function(response) {
                if (response.booking) {
                    // Auto-fill car if not already selected
                    if (!carId && response.booking.car_id) {
                        $('#car_id').val(response.booking.car_id).trigger('change.select2');
                    }
                    
                    // Auto-fill rent amount (charge_amount) in subtotal field
                    if (response.booking.charge_amount && !$('#subtotal').val()) {
                        $('#subtotal').val(parseFloat(response.booking.charge_amount).toFixed(2));
                        calculateTotal();
                    }
                    
                    // Handle weekly mileage limit
                    if (response.booking.weekly_mileage_limit) {
                        $('#mileageLimitInfo').show();
                        $('#mileageLimitText').text('Weekly Limit: ' + response.booking.weekly_mileage_limit + ' miles');
                        // Store limit for penalty calculation
                        $('#weekly_mileage').data('limit', response.booking.weekly_mileage_limit);
                        
                        // Immediately calculate penalty if mileage is already entered
                        const currentMileage = parseFloat($('#weekly_mileage').val()) || 0;
                        if (currentMileage > 0) {
                            calculateMileagePenalty();
                        }
                    } else {
                        $('#mileageLimitInfo').hide();
                        $('#mileageLimitText').text('');
                        $('#weekly_mileage').data('limit', 0);
                        calculateMileagePenalty();
                    }
                } else {
                    $('#mileageLimitInfo').hide();
                    $('#mileageLimitText').text('');
                    $('#weekly_mileage').data('limit', 0);
                    calculateMileagePenalty();
                }
            },
            error: function() {
                $('#mileageLimitInfo').hide();
                $('#weekly_mileage').data('limit', 0);
            }
        });
    } else {
        $('#mileageLimitInfo').hide();
        $('#weekly_mileage').data('limit', 0);
    }
}

// Handle mileage input - load booking info if needed, then calculate penalty
function handleMileageInput() {
    const weeklyMileage = parseFloat($('#weekly_mileage').val()) || 0;
    const weeklyLimit = parseFloat($('#weekly_mileage').data('limit')) || 0;
    const invoiceType = $('#invoice_type').val();
    const driverId = $('#driver_id').val();
    
    // If mileage is entered but limit not loaded, load booking info first
    if (weeklyMileage > 0 && invoiceType === 'driver' && driverId && weeklyLimit === 0) {
        loadBookingInfo();
        // Wait a bit for AJAX to complete, then calculate
        setTimeout(function() {
            calculateMileagePenalty();
        }, 500);
    } else {
        // Calculate immediately if limit is already loaded
        calculateMileagePenalty();
    }
}

// Calculate mileage penalty automatically
function calculateMileagePenalty() {
    const weeklyMileage = parseFloat($('#weekly_mileage').val()) || 0;
    const weeklyLimit = parseFloat($('#weekly_mileage').data('limit')) || 0;
    
    // Remove existing mileage penalty if any
    $('.mileage-penalty').remove();
    
    if (weeklyMileage > 0 && weeklyLimit > 0 && weeklyMileage > weeklyLimit) {
        const extraMiles = Math.round(weeklyMileage - weeklyLimit);
        const penaltyAmount = extraMiles * 0.25; // £0.25 per mile
        
        $('#mileagePenaltyInfo').show();
        $('#mileagePenaltyText').text('Extra: ' + extraMiles + ' miles × £0.25 = £' + penaltyAmount.toFixed(2));
        
        // Add mileage penalty to penalties section
        const container = document.getElementById('penaltiesContainer');
        const penaltyDiv = document.createElement('div');
        penaltyDiv.className = 'row mb-2 penalty-row mileage-penalty';
        penaltyDiv.dataset.index = penaltyIndex;
        
        penaltyDiv.innerHTML = `
            <div class="col-md-5">
                <input type="number" class="form-control penalty-amount" name="penalties[${penaltyIndex}][amount]" value="${penaltyAmount.toFixed(2)}" min="0" step="0.01" placeholder="Amount" oninput="calculateTotal()" required readonly>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control penalty-reason" name="penalties[${penaltyIndex}][reason]" value="Extra Mileage (${extraMiles} miles × £0.25)" placeholder="Reason" maxlength="500" readonly>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm btn-secondary" disabled>
                    <i class="bi bi-lock"></i>
                </button>
            </div>
        `;
        
        container.appendChild(penaltyDiv);
        penaltyIndex++;
    } else if (weeklyMileage > 0 && weeklyLimit > 0 && weeklyMileage <= weeklyLimit) {
        // Mileage is within limit
        $('#mileagePenaltyInfo').hide();
        $('#mileagePenaltyText').text('');
    } else if (weeklyMileage > 0 && weeklyLimit === 0) {
        // Mileage entered but limit not loaded yet
        $('#mileagePenaltyInfo').show();
        $('#mileagePenaltyText').text('Loading booking info...');
    } else {
        $('#mileagePenaltyInfo').hide();
        $('#mileagePenaltyText').text('');
    }
    
    calculateTotal();
}

function calculateTotal() {
    const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    
    // Calculate VAT as percentage of amount
    let tax = 0;
    const vatCheckbox = document.getElementById('vat_checkbox');
    if (vatCheckbox.checked) {
        const vatPercentage = parseFloat(document.getElementById('vat_percentage').value) || 0;
        tax = (subtotal * vatPercentage) / 100;
        document.getElementById('tax').value = tax.toFixed(2);
    } else {
        document.getElementById('tax').value = '0';
    }
    
    // Calculate total penalties
    let totalPenalties = 0;
    document.querySelectorAll('.penalty-amount').forEach(input => {
        const amount = parseFloat(input.value) || 0;
        totalPenalties += amount;
    });
    
    const totalAmount = subtotal + tax + totalPenalties - discount;
    
    // Update display
    document.getElementById('totalAmountDisplay').textContent = totalAmount.toFixed(2);
    
    // Update summary table
    updateSummaryTable(subtotal, tax, totalPenalties, discount, totalAmount);
}

function updateSummaryTable(subtotal, tax, penalties, discount, total) {
    const tbody = document.getElementById('summaryTableBody');
    const card = document.getElementById('invoiceSummaryCard');
    
    tbody.innerHTML = '';
    
    if (subtotal > 0) {
        tbody.innerHTML += `<tr><td>Amount</td><td class="text-end">${subtotal.toFixed(2)}</td></tr>`;
    }
    if (tax > 0) {
        tbody.innerHTML += `<tr><td>VAT</td><td class="text-end">${tax.toFixed(2)}</td></tr>`;
    }
    if (penalties > 0) {
        tbody.innerHTML += `<tr><td>Penalties</td><td class="text-end">${penalties.toFixed(2)}</td></tr>`;
    }
    if (discount > 0) {
        tbody.innerHTML += `<tr><td>Discount</td><td class="text-end text-danger">-${discount.toFixed(2)}</td></tr>`;
    }
    
    if (tbody.innerHTML.trim() !== '') {
        card.style.display = 'block';
    } else {
        card.style.display = 'none';
    }
}

// Initial calculation
document.addEventListener('DOMContentLoaded', function() {
    calculateTotal();
});
</script>
@endpush
