@extends('layouts.app')

@section('title', 'Edit Receipt')
@section('page-title', 'Edit Receipt - ' . $driver->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $driver->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Receipts</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Receipt</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Receipt - {{ $payment->payment_number }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.update', [$driver->id, $payment->id]) : (auth()->user()->isManager() ? route('manager.drivers.payments.update', [$driver->id, $payment->id]) : route('employee.drivers.payments.update', [$driver->id, $payment->id])) }}" method="POST" id="paymentForm">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information -->
                        <div class="mb-4">
                            <h6 class="mb-3" style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">Basic Information</h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="payment_type" class="form-label">Receipt Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('payment_type') is-invalid @enderror" id="payment_type" name="payment_type" required>
                                        <option value="">Select Receipt Type</option>
                                        <option value="weekly" {{ old('payment_type', $payment->payment_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ old('payment_type', $payment->payment_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    </select>
                                    @error('payment_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="invoice_id" class="form-label">Invoice (Optional)</label>
                                    <select class="form-select @error('invoice_id') is-invalid @enderror" id="invoice_id" name="invoice_id">
                                        <option value="">Select Invoice</option>
                                        @foreach($pendingInvoices as $invoice)
                                            <option value="{{ $invoice->id }}" 
                                                    data-total="{{ $invoice->total_amount }}"
                                                    data-due-date="{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '' }}"
                                                    data-paid="{{ $invoice->paid_amount ?? 0 }}"
                                                    data-remaining="{{ $invoice->remaining_amount ?? $invoice->total_amount }}"
                                                    data-penalty="{{ $invoice->penalty_amount ?? 0 }}"
                                                    data-extra-mileage="{{ $invoice->extra_mileage_charges ?? 0 }}"
                                                    data-subtotal="{{ $invoice->subtotal ?? 0 }}"
                                                    {{ old('invoice_id', $payment->invoice_id) == $invoice->id ? 'selected' : '' }}>
                                                {{ $invoice->invoice_number }} - Total: £{{ number_format($invoice->total_amount, 2) }} | Remaining: £{{ number_format($invoice->remaining_amount ?? $invoice->total_amount, 2) }}
                                            </option>
                                        @endforeach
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
                                                <div>Penalty: <span id="invoicePenalty" class="text-danger">£0.00</span></div>
                                                <div>Extra Mileage: <span id="invoiceMileage" class="text-warning">£0.00</span></div>
                                                <div class="mt-1"><strong>Total: <span id="invoiceTotal">£0.00</span></strong></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="payment_date" class="form-label">Receipt Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', $payment->payment_date->format('Y-m-d')) }}" required>
                                    @error('payment_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', $payment->due_date->format('Y-m-d')) }}" required>
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="base_amount" class="form-label">Base Amount <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('base_amount') is-invalid @enderror" id="base_amount" name="base_amount" value="{{ old('base_amount', $payment->base_amount) }}" min="0" step="0.01" placeholder="0.00" required>
                                    @error('base_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ old('status', $payment->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="overdue" {{ old('status', $payment->status) == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                        <option value="right_off" {{ old('status', $payment->status) == 'right_off' ? 'selected' : '' }}>Right-Off</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <!-- Penalty Section -->
                        <div class="mb-4">
                            <h6 class="mb-3" style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">Penalty</h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="penalty_amount" class="form-label">Penalty Amount (£)</label>
                                    <input type="number" class="form-control @error('penalty_amount') is-invalid @enderror" id="penalty_amount" name="penalty_amount" value="{{ old('penalty_amount', $payment->penalty_amount ?? 0) }}" min="0" step="0.01" placeholder="0.00">
                                    @error('penalty_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="penalty_reason" class="form-label">Penalty Reason</label>
                                    <input type="text" class="form-control @error('penalty_reason') is-invalid @enderror" id="penalty_reason" name="penalty_reason" value="{{ old('penalty_reason', $payment->penalty_reason) }}" placeholder="e.g., Late payment">
                                    @error('penalty_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Fine & PCN Section -->
                        <div class="mb-4">
                            <h6 class="mb-3" style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">Fine & PCN/Challan</h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="fine_amount" class="form-label">Fine Amount (£)</label>
                                    <input type="number" class="form-control @error('fine_amount') is-invalid @enderror" id="fine_amount" name="fine_amount" value="{{ old('fine_amount', $payment->fine_amount ?? 0) }}" min="0" step="0.01" placeholder="0.00">
                                    @error('fine_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="challan_amount" class="form-label">PCN/Challan Amount (£)</label>
                                    <input type="number" class="form-control @error('challan_amount') is-invalid @enderror" id="challan_amount" name="challan_amount" value="{{ old('challan_amount', $payment->challan_amount ?? 0) }}" min="0" step="0.01" placeholder="0.00">
                                    @error('challan_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="challan_details" class="form-label">PCN/Challan Details</label>
                                    <input type="text" class="form-control @error('challan_details') is-invalid @enderror" id="challan_details" name="challan_details" value="{{ old('challan_details', $payment->challan_details) }}" placeholder="PCN reference or details">
                                    @error('challan_details')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <!-- Right-Off Section -->
                        <div class="mb-4">
                            <h6 class="mb-3" style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">Right-Off (Remove Penalty/Fine)</h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="right_off_amount" class="form-label">Right-Off Amount</label>
                                    <input type="number" class="form-control @error('right_off_amount') is-invalid @enderror" id="right_off_amount" name="right_off_amount" value="{{ old('right_off_amount', $payment->right_off_amount ?? 0) }}" min="0" step="0.01" placeholder="0.00">
                                    @error('right_off_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Amount to remove from penalty/fine</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="right_off_reason" class="form-label">Right-Off Reason</label>
                                    <input type="text" class="form-control @error('right_off_reason') is-invalid @enderror" id="right_off_reason" name="right_off_reason" value="{{ old('right_off_reason', $payment->right_off_reason) }}" placeholder="Reason for right-off">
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
                                        <div class="col-6"><span>Base Amount:</span></div>
                                        <div class="col-6 text-end" id="display_base">£{{ number_format($payment->base_amount, 2) }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><span>Penalty:</span></div>
                                        <div class="col-6 text-end text-danger" id="display_penalty">+ £{{ number_format($payment->penalty_amount ?? 0, 2) }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><span>Fine + PCN:</span></div>
                                        <div class="col-6 text-end text-warning" id="display_fine">+ £{{ number_format(($payment->fine_amount ?? 0) + ($payment->challan_amount ?? 0), 2) }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><span>Right Off:</span></div>
                                        <div class="col-6 text-end text-success" id="display_rightoff">- £{{ number_format($payment->right_off_amount ?? 0, 2) }}</div>
                                    </div>
                                    <hr class="my-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <label class="form-label fw-bold mb-0">Total Amount:</label>
                                        </div>
                                        <div class="col-6 text-end">
                                            <h4 class="mb-0" id="total_amount_display">£{{ number_format($payment->total_amount, 2) }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Additional notes...">{{ old('notes', $payment->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($payment->booking_id)
                            <input type="hidden" name="booking_id" value="{{ $payment->booking_id }}">
                        @endif

                        <div class="d-flex justify-content-between">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Receipt</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseAmount = document.getElementById('base_amount');
    const penaltyAmount = document.getElementById('penalty_amount');
    const fineAmount = document.getElementById('fine_amount');
    const challanAmount = document.getElementById('challan_amount');
    const rightOffAmount = document.getElementById('right_off_amount');
    const totalDisplay = document.getElementById('total_amount_display');

    function calculateTotal() {
        const base = parseFloat(baseAmount.value) || 0;
        const penalty = parseFloat(penaltyAmount.value) || 0;
        const fine = parseFloat(fineAmount.value) || 0;
        const challan = parseFloat(challanAmount.value) || 0;
        const rightOff = parseFloat(rightOffAmount.value) || 0;
        
        const total = base + penalty + fine + challan - rightOff;
        const finalTotal = Math.max(0, total);
        
        // Update breakdown display
        document.getElementById('display_base').textContent = '£' + base.toFixed(2);
        document.getElementById('display_penalty').textContent = '+ £' + penalty.toFixed(2);
        document.getElementById('display_fine').textContent = '+ £' + (fine + challan).toFixed(2);
        document.getElementById('display_rightoff').textContent = '- £' + rightOff.toFixed(2);
        totalDisplay.textContent = '£' + finalTotal.toFixed(2);
    }

    baseAmount.addEventListener('input', calculateTotal);
    penaltyAmount.addEventListener('input', calculateTotal);
    fineAmount.addEventListener('input', calculateTotal);
    challanAmount.addEventListener('input', calculateTotal);
    rightOffAmount.addEventListener('input', calculateTotal);
    
    // Invoice selection handler
    const invoiceSelect = document.getElementById('invoice_id');
    const invoiceInfo = document.getElementById('invoiceInfo');
    const invoiceRemaining = document.getElementById('invoiceRemaining');
    
    invoiceSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const total = parseFloat(selectedOption.dataset.total) || 0;
            const paid = parseFloat(selectedOption.dataset.paid) || 0;
            const remaining = parseFloat(selectedOption.dataset.remaining) || 0;
            const penalty = parseFloat(selectedOption.dataset.penalty) || 0;
            const extraMileage = parseFloat(selectedOption.dataset.extraMileage) || 0;
            const subtotal = parseFloat(selectedOption.dataset.subtotal) || 0;
            
            invoiceInfo.style.display = 'block';
            invoiceRemaining.innerHTML = `Invoice Total: £${total.toFixed(2)} | Paid: £${paid.toFixed(2)} | <strong>Remaining: £${remaining.toFixed(2)}</strong>`;
            
            // Show breakdown if penalty or mileage charges exist
            const breakdownDiv = document.getElementById('invoiceBreakdown');
            if (penalty > 0 || extraMileage > 0) {
                breakdownDiv.style.display = 'block';
                document.getElementById('invoiceSubtotal').textContent = '£' + subtotal.toFixed(2);
                document.getElementById('invoicePenalty').textContent = '£' + penalty.toFixed(2);
                document.getElementById('invoiceMileage').textContent = '£' + extraMileage.toFixed(2);
                document.getElementById('invoiceTotal').textContent = '£' + total.toFixed(2);
            } else {
                breakdownDiv.style.display = 'none';
            }
            
            // Auto-fill base amount with remaining balance (includes penalty and mileage)
            if (remaining > 0) {
                baseAmount.value = remaining.toFixed(2);
            }
        } else {
            invoiceInfo.style.display = 'none';
        }
        calculateTotal();
    });
    
    // Trigger change event if invoice is already selected
    if (invoiceSelect.value) {
        invoiceSelect.dispatchEvent(new Event('change'));
    }
    
    calculateTotal();
});
</script>
@endsection

