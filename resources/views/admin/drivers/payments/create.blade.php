@extends('layouts.app')

@section('title', 'Create Receipt')
@section('page-title', 'Create Receipt - ' . $driver->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $driver->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Receipts</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Create Receipt</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                        <h5 class="mb-0">Create Receipt</h5>
                    </div>
                    <div class="card-body">
                        <form
                            action="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.store', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.store', $driver->id) : route('employee.drivers.payments.store', $driver->id)) }}"
                            method="POST" id="paymentForm">
                            @csrf

                            <!-- Basic Information -->
                            <div class="mb-4">
                                <h6 class="mb-3"
                                    style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">
                                    Basic Information</h6>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="payment_type" class="form-label">Receipt Type <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('payment_type') is-invalid @enderror"
                                            id="payment_type" name="payment_type" required>
                                            <option value="">Select Receipt Type</option>
                                            <option value="weekly" {{ old('payment_type', $activeBooking->charge_type ?? '') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                            <option value="monthly" {{ old('payment_type', $activeBooking->charge_type ?? '') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                        </select>
                                        @error('payment_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="invoice_id" class="form-label">Invoice (Optional - Auto-deducts from
                                            invoice)</label>
                                        <select class="form-select @error('invoice_id') is-invalid @enderror"
                                            id="invoice_id" name="invoice_id">
                                            <option value="">Select Invoice (or leave empty for general payment)</option>
                                            @forelse($pendingInvoices as $invoice)
                                                <option value="{{ $invoice->id }}" data-total="{{ $invoice->total_amount }}"
                                                    data-due-date="{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '' }}"
                                                    data-paid="{{ $invoice->paid_amount ?? 0 }}"
                                                    data-remaining="{{ $invoice->remaining_amount ?? $invoice->total_amount }}"
                                                    data-penalty="{{ $invoice->penalty_amount ?? 0 }}"
                                                    data-extra-mileage="{{ $invoice->extra_mileage_charges ?? 0 }}"
                                                    data-subtotal="{{ $invoice->subtotal ?? 0 }}" {{ old('invoice_id') == $invoice->id ? 'selected' : '' }}>
                                                    {{ $invoice->invoice_number }} - Total: £
                                                    {{ number_format($invoice->total_amount, 2) }} | Remaining: £
                                                    {{ number_format($invoice->remaining_amount ?? $invoice->total_amount, 2) }}
                                                </option>
                                            @empty
                                                <option value="" disabled>No unpaid invoices available</option>
                                            @endforelse
                                        </select>
                                        @error('invoice_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div id="invoiceInfo" class="mt-2" style="display: none;">
                                            <div class="alert alert-info p-2 mb-2" style="font-size: 0.85rem;">
                                                <div id="invoiceRemaining"></div>
                                                <div id="invoiceBreakdown" class="mt-2" style="display: none;">
                                                    <hr class="my-2">
                                                    <div><strong>Invoice Breakdown:</strong></div>
                                                    <div>Subtotal: <span id="invoiceSubtotal">£0.00</span></div>
                                                    <div>Penalty: <span id="invoicePenalty" class="text-danger">£0.00</span>
                                                    </div>
                                                    <div>Late Fee: <span id="invoiceLateFee"
                                                            class="text-danger">£0.00</span></div>
                                                    <div class="mt-1"><strong>Total: <span
                                                                id="invoiceTotal">£0.00</span></strong></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="penalty_amount" class="form-label">Manual Penalty Amount</label>
                                    <input type="number" class="form-control @error('penalty_amount') is-invalid @enderror"
                                        id="penalty_amount" name="penalty_amount" value="{{ old('penalty_amount', 0) }}"
                                        min="0" step="0.01" placeholder="0.00">
                                    @error('penalty_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div id="autoPenaltyInfo" class="form-text text-danger mt-1" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Late Payment: <span
                                            id="autoPenaltyText"></span> (Auto-calculated)
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="penalty_reason" class="form-label">Penalty Reason</label>
                                    <input type="text" class="form-control @error('penalty_reason') is-invalid @enderror"
                                        id="penalty_reason" name="penalty_reason" value="{{ old('penalty_reason') }}"
                                        placeholder="Reason for manual penalty">
                                    @error('penalty_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="payment_date" class="form-label">Receipt Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('payment_date') is-invalid @enderror"
                                        id="payment_date" name="payment_date"
                                        value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                    @error('payment_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="due_date" class="form-label">Due Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('due_date') is-invalid @enderror"
                                        id="due_date" name="due_date" value="{{ old('due_date') }}" required>
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div id="lateFeeInfo" class="alert alert-danger mt-2 p-2"
                                        style="font-size: 0.85rem; display: none;">
                                        <strong><i class="fas fa-exclamation-triangle"></i> Late Fee Detected:</strong><br>
                                        <span id="lateFeeText"></span><br>
                                        <strong>Amount: <span id="lateFeeAmount">£0.00</span></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="base_amount" class="form-label">Base Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('base_amount') is-invalid @enderror"
                                        id="base_amount" name="base_amount"
                                        value="{{ old('base_amount', $activeBooking->charge_amount ?? 0) }}" min="0"
                                        step="0.01" placeholder="0.00" required>
                                    @error('base_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status"
                                        name="status" required>
                                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="overdue" {{ old('status') == 'overdue' ? 'selected' : '' }}>Overdue
                                        </option>
                                        <option value="right_off" {{ old('status') == 'right_off' ? 'selected' : '' }}>
                                            Right-Off</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                    </div>


                    <!-- Right-Off Section -->
                    <div class="mb-4">
                        <h6 class="mb-3"
                            style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">
                            Right-Off (Remove Penalty/Fine)</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="right_off_amount" class="form-label">Right-Off Amount</label>
                                <input type="number" class="form-control @error('right_off_amount') is-invalid @enderror"
                                    id="right_off_amount" name="right_off_amount" value="{{ old('right_off_amount', 0) }}"
                                    min="0" step="0.01" placeholder="0.00">
                                @error('right_off_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Amount to remove from penalty/fine</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="right_off_reason" class="form-label">Right-Off Reason</label>
                                <input type="text" class="form-control @error('right_off_reason') is-invalid @enderror"
                                    id="right_off_reason" name="right_off_reason" value="{{ old('right_off_reason') }}"
                                    placeholder="Reason for right-off">
                                @error('right_off_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Total Amount Display -->
                    <div class="mb-4">
                        <div class="card border-0" style="background-color: var(--sidebar-hover);">
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Amount Paid Now:</label>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span id="base_display">£0.00</span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Penalty (Manual / Late):</label>
                                    </div>
                                    <div class="col-md-6 text-end text-danger">
                                        <span id="penalty_display">+ £0.00</span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Right-Off:</label>
                                    </div>
                                    <div class="col-md-6 text-end text-success">
                                        <span id="rightoff_display">- £0.00</span>
                                    </div>
                                </div>
                                <hr>
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Invoice Outstanding (incl. late fee):</label>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span id="invoice_outstanding_display">£0.00</span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Remaining After This Payment:</label>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span id="remaining_after_display">£0.00</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Paid Now:</label>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <h4 class="mb-0" id="total_amount_display">£0.00</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3"
                            placeholder="Additional notes...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($activeBooking)
                        <input type="hidden" name="booking_id" value="{{ $activeBooking->id }}">
                    @endif

                    <div class="d-flex justify-content-between">
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}"
                            class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Receipt</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const baseAmount = document.getElementById('base_amount');
            const penaltyAmount = document.getElementById('penalty_amount');
            const rightOffAmount = document.getElementById('right_off_amount');
            const totalDisplay = document.getElementById('total_amount_display');
            const paymentDateInput = document.getElementById('payment_date');
            const dueDateInput = document.getElementById('due_date');
            const invoiceSelect = document.getElementById('invoice_id');
            const invoiceInfo = document.getElementById('invoiceInfo');
            const invoiceRemaining = document.getElementById('invoiceRemaining');
            // Get driver ID from URL
            const driverId = '{{ $driver->id }}';
            const detailsUrl = `{{ route('admin.drivers.payments.details.invoice', ['driverId' => '__DRIVER_ID__']) }}`.replace('__DRIVER_ID__', driverId);

            // Track currently selected invoice and late fee
            let currentInvoice = null;
            let currentLateFee = 0;
            let originalBaseAmount = 0; // Track original base amount before right-off adjustments

            function calculateTotal() {
                const base = parseFloat(baseAmount.value) || 0;
                const manualPenalty = parseFloat(penaltyAmount.value) || 0;
                const rightOff = parseFloat(rightOffAmount.value) || 0;

                // Invoice remaining (without late fee) from last fetched invoice
                const invoiceRemainingAmt = currentInvoice ? parseFloat(currentInvoice.remaining_amount || 0) : 0;

                // Display the penalty value that will be saved (manualPenalty input).
                // currentLateFee is used to calculate invoice outstanding (shown separately)
                const totalLateAndManual = manualPenalty;

                // Invoice outstanding including late fee
                const invoiceOutstanding = Math.max(0, invoiceRemainingAmt + currentLateFee);

                // Total being applied = base + right_off
                const totalApplied = base + rightOff;

                // Remaining balance after this payment (invoice outstanding - total applied)
                const remainingAfter = Math.max(0, invoiceOutstanding - totalApplied);

                // Update displays (currency in £)
                document.getElementById('base_display').textContent = '£' + base.toFixed(2);
                document.getElementById('penalty_display').textContent = '+ £' + totalLateAndManual.toFixed(2);
                document.getElementById('rightoff_display').textContent = '- £' + rightOff.toFixed(2);
                document.getElementById('invoice_outstanding_display').textContent = '£' + invoiceOutstanding.toFixed(2);
                document.getElementById('remaining_after_display').textContent = '£' + remainingAfter.toFixed(2);
                totalDisplay.textContent = '£' + base.toFixed(2);
            }

            // Event listeners for calculations
            baseAmount.addEventListener('input', function () {
                // When base amount is manually changed, update original
                originalBaseAmount = parseFloat(baseAmount.value) || 0;
                calculateTotal();
            });
            penaltyAmount.addEventListener('input', calculateTotal);

            // Right-off change handler - auto-adjust base amount
            rightOffAmount.addEventListener('input', function () {
                const rightOff = parseFloat(rightOffAmount.value) || 0;

                // If we have an original base amount, reduce it by right-off
                if (originalBaseAmount > 0) {
                    const newBase = Math.max(0, originalBaseAmount - rightOff);
                    baseAmount.value = newBase.toFixed(2);
                }

                calculateTotal();
            });

            // Due date change handler - calculate late fee
            dueDateInput.addEventListener('change', async function () {
                const dueDateValue = this.value;

                if (!dueDateValue) {
                    document.getElementById('lateFeeInfo').style.display = 'none';
                    penaltyAmount.value = 0;
                    calculateTotal();
                    return;
                }

                try {
                    // Check if due date is in past and calculate late fee
                    const response = await fetch(detailsUrl.replace('/details/invoice', '/calculate-late-fee'), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            due_date: dueDateValue
                        })
                    });

                    const data = await response.json();

                    if (response.ok && data.late_fee > 0) {
                        // Show late fee info
                        document.getElementById('lateFeeInfo').style.display = 'block';
                        document.getElementById('lateFeeAmount').textContent = '£' + data.late_fee.toFixed(2);
                        document.getElementById('lateFeeText').textContent = `${data.days_overdue} days × £15/day`;

                        // Auto-set penalty amount
                        penaltyAmount.value = data.late_fee.toFixed(2);
                        currentLateFee = parseFloat(data.late_fee) || 0;

                        // When late fee is detected, add it to the original base amount
                        // so driver pays: remaining + late fee
                        if (currentInvoice && currentLateFee > 0) {
                            const remainingWithLateFee = parseFloat(currentInvoice.remaining_amount || 0) + currentLateFee;
                            originalBaseAmount = remainingWithLateFee;
                            baseAmount.value = remainingWithLateFee.toFixed(2);
                        }
                    } else {
                        // No late fee - hide info
                        document.getElementById('lateFeeInfo').style.display = 'none';
                        penaltyAmount.value = 0;
                        currentLateFee = 0;
                    }

                    calculateTotal();
                } catch (error) {
                    console.error('Error calculating late fee:', error);
                    document.getElementById('lateFeeInfo').style.display = 'none';
                }
            });

            // Invoice selection handler with AJAX
            invoiceSelect.addEventListener('change', async function () {
                const selectedOption = this.options[this.selectedIndex];
                const invoiceId = selectedOption.value;

                if (!invoiceId) {
                    invoiceInfo.style.display = 'none';
                    baseAmount.value = '';
                    penaltyAmount.value = 0;
                    rightOffAmount.value = 0;
                    dueDateInput.value = '';
                    originalBaseAmount = 0;
                    document.getElementById('lateFeeInfo').style.display = 'none';
                    calculateTotal();
                    return;
                }

                try {
                    // Fetch invoice details via AJAX
                    const response = await fetch(detailsUrl + '?invoice_id=' + invoiceId);
                    const data = await response.json();

                    if (response.ok) {
                        invoiceInfo.style.display = 'block';

                        // Store current invoice details for calculations
                        currentInvoice = data;
                        currentLateFee = 0; // will be updated by due-date check

                        // Display invoice info with breakdown
                        let remainingText = `Invoice Total: £${data.invoice_total.toFixed(2)} | Paid: £${data.paid_amount.toFixed(2)} | <strong>Remaining: £${data.remaining_amount.toFixed(2)}</strong>`;

                        // Show penalty breakdown if exists
                        if (data.penalty_amount > 0) {
                            remainingText += `<br><small class="text-warning">Includes Penalty: £${data.penalty_amount.toFixed(2)}</small>`;
                        }
                        invoiceRemaining.innerHTML = remainingText;

                        // Show invoice breakdown section
                        document.getElementById('invoiceBreakdown').style.display = 'block';
                        document.getElementById('invoiceSubtotal').textContent = '£' + data.subtotal.toFixed(2);
                        document.getElementById('invoicePenalty').textContent = '£' + (data.penalty_amount || 0).toFixed(2);
                        document.getElementById('invoiceTotal').textContent = '£' + data.invoice_total.toFixed(2);

                        // Auto-fill due date
                        if (data.due_date) {
                            dueDateInput.value = data.due_date;
                        }

                        // Auto-fill base amount with remaining (suggested amount to pay)
                        // This includes any penalties that are part of the invoice
                        originalBaseAmount = parseFloat(data.remaining_amount) || 0;
                        baseAmount.value = originalBaseAmount.toFixed(2);

                        // Reset right-off when selecting new invoice
                        rightOffAmount.value = 0;

                        // Trigger due date change so late-fee calculation runs when invoice due date is in past
                        dueDateInput.dispatchEvent(new Event('change'));

                        calculateTotal();
                    }
                } catch (error) {
                    console.error('Error fetching invoice details:', error);
                    invoiceInfo.style.display = 'none';
                }
            });

            // Initial calculation
            calculateTotal();
        });
    </script>
@endsection