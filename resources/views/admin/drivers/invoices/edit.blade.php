@extends('layouts.app')

@section('title', 'Edit Invoice')
@section('page-title', 'Edit Invoice - ' . $driver->name)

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
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Ledger</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Invoice</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                        <h5 class="mb-0">Edit Invoice - {{ $invoice->invoice_number }}</h5>
                    </div>
                    <div class="card-body">
                        <form
                            action="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.update', [$driver->id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.update', [$driver->id, $invoice->id]) : route('employee.drivers.invoices.update', [$driver->id, $invoice->id])) }}"
                            method="POST">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="driver_id" value="{{ $driver->id }}">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="invoice_type" class="form-label">Bill To <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('invoice_type') is-invalid @enderror"
                                        id="invoice_type" name="invoice_type" required>
                                        <option value="driver" {{ old('invoice_type', $invoice->invoice_type) == 'driver' ? 'selected' : '' }}>Driver</option>
                                        <option value="maintenance" {{ old('invoice_type', $invoice->invoice_type) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="insurance_company" {{ old('invoice_type', $invoice->invoice_type) == 'insurance_company' ? 'selected' : '' }}>Insurance
                                            Company</option>
                                    </select>
                                    @error('invoice_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="invoice_date" class="form-label">Invoice Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('invoice_date') is-invalid @enderror"
                                        id="invoice_date" name="invoice_date"
                                        value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}" required>
                                    @error('invoice_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="period_type" class="form-label">Period Type</label>
                                    <select class="form-select @error('period_type') is-invalid @enderror" id="period_type"
                                        name="period_type">
                                        <option value="">Select Period Type (Optional)</option>
                                        <option value="weekly" {{ old('period_type', $invoice->period_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ old('period_type', $invoice->period_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    </select>
                                    @error('period_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="period_start_date" class="form-label">Period Start Date</label>
                                    <input type="date" class="form-control @error('period_start_date') is-invalid @enderror"
                                        id="period_start_date" name="period_start_date"
                                        value="{{ old('period_start_date', $invoice->period_start_date ? $invoice->period_start_date->format('Y-m-d') : '') }}">
                                    @error('period_start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="period_end_date" class="form-label">Period End Date</label>
                                    <input type="date" class="form-control @error('period_end_date') is-invalid @enderror"
                                        id="period_end_date" name="period_end_date"
                                        value="{{ old('period_end_date', $invoice->period_end_date ? $invoice->period_end_date->format('Y-m-d') : '') }}">
                                    @error('period_end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="subtotal" class="form-label">Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('subtotal') is-invalid @enderror"
                                        id="subtotal" name="subtotal" value="{{ old('subtotal', $invoice->subtotal) }}"
                                        min="0" step="0.01" required oninput="calculateTotal()">
                                    @error('subtotal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="vat_checkbox"
                                            name="vat_checkbox" {{ old('vat_checkbox', ($invoice->tax ?? 0) > 0) ? 'checked' : '' }} onchange="toggleVATField()">
                                        <label class="form-check-label" for="vat_checkbox">
                                            Add VAT
                                        </label>
                                    </div>
                                    <div id="vat_field_container"
                                        style="display: {{ old('vat_checkbox', ($invoice->tax ?? 0) > 0) ? 'block' : 'none' }};">
                                        @php
                                            $vatPercentage = 0;
                                            if (($invoice->tax ?? 0) > 0 && $invoice->subtotal > 0) {
                                                $vatPercentage = ($invoice->tax / $invoice->subtotal) * 100;
                                            }
                                        @endphp
                                        <label for="vat_percentage" class="form-label">VAT Percentage</label>
                                        <input type="number"
                                            class="form-control @error('vat_percentage') is-invalid @enderror"
                                            id="vat_percentage" name="vat_percentage"
                                            value="{{ old('vat_percentage', $vatPercentage) }}" min="0" max="100"
                                            step="0.01" placeholder="0.00" oninput="calculateTotal()">
                                        @error('vat_percentage')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <input type="hidden" id="tax" name="tax"
                                            value="{{ old('tax', $invoice->tax ?? 0) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="discount" class="form-label">Discount</label>
                                    <input type="number" class="form-control @error('discount') is-invalid @enderror"
                                        id="discount" name="discount" value="{{ old('discount', $invoice->discount ?? 0) }}"
                                        min="0" step="0.01" oninput="calculateTotal()">
                                    @error('discount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="challan_number" class="form-label">Challan Number</label>
                                    <input type="text" class="form-control @error('challan_number') is-invalid @enderror"
                                        id="challan_number" name="challan_number"
                                        value="{{ old('challan_number', $invoice->challan_number) }}"
                                        placeholder="Challan number">
                                    @error('challan_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Penalties Section -->
                            <div class="mb-4">
                                <h6 class="mb-3"
                                    style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">
                                    Penalties</h6>
                                <div id="penaltiesContainer">
                                    @php
                                        $existingPenalties = $invoice->penalties ?? collect();
                                    @endphp
                                    @if($existingPenalties->count() > 0)
                                        @foreach($existingPenalties as $index => $penalty)
                                            <div class="row mb-2 penalty-row" data-index="{{ $index }}">
                                                <div class="col-md-5">
                                                    <input type="number" class="form-control penalty-amount"
                                                        name="penalties[{{ $index }}][amount]" min="0" step="0.01"
                                                        placeholder="Amount" value="{{ $penalty->amount }}"
                                                        oninput="calculateTotal()" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" class="form-control penalty-reason"
                                                        name="penalties[{{ $index }}][reason]" placeholder="Reason"
                                                        value="{{ $penalty->reason }}" maxlength="500">
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-sm btn-danger remove-penalty"
                                                        onclick="removePenalty({{ $index }})">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addPenaltyBtn">
                                    <i class="bi bi-plus-circle me-2"></i>Add Penalty
                                </button>
                            </div>

                            <!-- Auto Penalty Display (Read-only) -->
                            <div class="mb-3">
                                <label class="form-label">Auto Penalty (15 rs/day)</label>
                                <input type="number" class="form-control" id="auto_penalty" name="penalty_amount"
                                    value="{{ old('penalty_amount', $invoice->penalty_amount ?? 0) }}" min="0" step="0.01"
                                    readonly style="background-color: #f8f9fa;">
                                <small class="text-muted">Auto-calculated based on due date (read-only)</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status"
                                        name="status" required>
                                        <option value="draft" {{ old('status', $invoice->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="sent" {{ old('status', $invoice->status) == 'sent' ? 'selected' : '' }}>Sent</option>
                                        <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="overdue" {{ old('status', $invoice->status) == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="due_date" class="form-label">Due Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('due_date') is-invalid @enderror"
                                        id="due_date" name="due_date"
                                        value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" required>
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Can be set to past date for back-dated invoices</small>
                                </div>
                            </div>

                            <!-- Invoice Summary -->
                            <div class="mb-4">
                                <div class="card border-0" style="background-color: var(--sidebar-hover);">
                                    <div class="card-body">
                                        <h6 class="mb-3">Invoice Summary</h6>
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label">Amount:</label>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <span id="subtotal_display">£0.00</span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label">Tax:</label>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <span id="tax_display">£0.00</span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label">Auto Penalty:</label>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <span id="auto_penalty_display">£0.00</span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label">Manual Penalties:</label>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <span id="manual_penalties_display">£0.00</span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label">Discount:</label>
                                            </div>
                                            <div class="col-md-6 text-end text-success">
                                                <span id="discount_display">- £0.00</span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Total Amount:</label>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <h5 class="mb-0" id="total_amount_display">£0.00</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes"
                                    rows="3">{{ old('notes', $invoice->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Update Invoice</button>
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}"
                                    class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let penaltyIndex = {{ ($invoice->penalties ?? collect())->count() }};

        document.getElementById('addPenaltyBtn').addEventListener('click', function () {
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

        function calculateTotal() {
            const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const autoPenalty = parseFloat(document.getElementById('auto_penalty').value) || 0;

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

            // Calculate manual penalties
            let manualPenalties = 0;
            document.querySelectorAll('.penalty-amount').forEach(input => {
                manualPenalties += parseFloat(input.value) || 0;
            });

            const total = subtotal + tax + autoPenalty + manualPenalties - discount;
            const finalTotal = Math.max(0, total);

            // Update displays
            document.getElementById('subtotal_display').textContent = '£' + subtotal.toFixed(2);
            document.getElementById('tax_display').textContent = '£' + tax.toFixed(2);
            document.getElementById('auto_penalty_display').textContent = '£' + autoPenalty.toFixed(2);
            document.getElementById('manual_penalties_display').textContent = '£' + manualPenalties.toFixed(2);
            document.getElementById('discount_display').textContent = '- £' + discount.toFixed(2);
            document.getElementById('total_amount_display').textContent = '£' + finalTotal.toFixed(2);
        }

        // Initialize calculation on page load
        document.addEventListener('DOMContentLoaded', function () {
            calculateTotal();
        });
    </script>
@endsection