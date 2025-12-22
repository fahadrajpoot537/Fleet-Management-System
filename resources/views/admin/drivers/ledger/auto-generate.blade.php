@extends('layouts.app')

@section('title', 'Auto Generate Ledger Entry')
@section('page-title', 'Auto Generate Ledger Entry - ' . $driver->name)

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
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Auto Generate</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                        <h5 class="mb-0">Auto Generate Ledger Entry from Invoices</h5>
                    </div>
                    <div class="card-body">
                        @if($invoices->isEmpty())
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                No unpaid invoices found for this driver.
                            </div>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}"
                                class="btn btn-secondary">Back to Ledger</a>
                        @else
                            <form
                                action="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.store-auto-generate', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.store-auto-generate', $driver->id) : route('employee.drivers.ledger.store-auto-generate', $driver->id)) }}"
                                method="POST">
                                @csrf

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Select Invoices <span class="text-danger">*</span></label>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th width="50">
                                                        <input type="checkbox" id="select-all" class="form-check-input">
                                                    </th>
                                                    <th>Invoice #</th>
                                                    <th>Date</th>
                                                    <th>Period</th>
                                                    <th class="text-end">Total Amount</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($invoices as $invoice)
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="invoice_ids[]" value="{{ $invoice->id }}"
                                                                class="form-check-input invoice-checkbox"
                                                                data-amount="{{ $invoice->total_amount }}">
                                                        </td>
                                                        <td>{{ $invoice->invoice_number }}</td>
                                                        <td>{{ $invoice->invoice_date->format('M d, Y') }}</td>
                                                        <td>
                                                            <span class="badge bg-info">{{ ucfirst($invoice->period_type) }}</span>
                                                            <br><small>{{ $invoice->period_start_date->format('M d') }} -
                                                                {{ $invoice->period_end_date->format('M d, Y') }}</small>
                                                        </td>
                                                        <td class="text-end fw-semibold">
                                                            £{{ number_format($invoice->total_amount, 2) }}</td>
                                                        <td>
                                                            @if($invoice->status == 'sent')
                                                                <span class="badge bg-info">Sent</span>
                                                            @else
                                                                <span class="badge bg-danger">Overdue</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4" class="text-end fw-bold">Selected Total:</td>
                                                    <td class="text-end fw-bold" id="selected-total">£0.00</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    @error('invoice_ids')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="entry_type" class="form-label">Entry Type <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('entry_type') is-invalid @enderror" id="entry_type"
                                            name="entry_type" required>
                                            <option value="">Select Entry Type</option>
                                            <option value="charge" {{ old('entry_type') == 'charge' ? 'selected' : '' }}>Charge
                                            </option>
                                            <option value="payment" {{ old('entry_type') == 'payment' ? 'selected' : '' }}>Payment
                                            </option>
                                            <option value="adjustment" {{ old('entry_type') == 'adjustment' ? 'selected' : '' }}>
                                                Adjustment</option>
                                        </select>
                                        @error('entry_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="period_type" class="form-label">Period Type <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('period_type') is-invalid @enderror" id="period_type"
                                            name="period_type" required>
                                            <option value="">Select Period Type</option>
                                            <option value="weekly" {{ old('period_type') == 'weekly' ? 'selected' : '' }}>Weekly
                                            </option>
                                            <option value="monthly" {{ old('period_type') == 'monthly' ? 'selected' : '' }}>
                                                Monthly</option>
                                        </select>
                                        @error('period_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="period_start_date" class="form-label">Period Start Date <span
                                                class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('period_start_date') is-invalid @enderror"
                                            id="period_start_date" name="period_start_date"
                                            value="{{ old('period_start_date') }}" required>
                                        @error('period_start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="period_end_date" class="form-label">Period End Date <span
                                                class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('period_end_date') is-invalid @enderror"
                                            id="period_end_date" name="period_end_date" value="{{ old('period_end_date') }}"
                                            required>
                                        @error('period_end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <input type="text" class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" value="{{ old('description') }}"
                                        placeholder="Auto-generated from selected invoices">
                                    <small class="text-muted">Leave empty to auto-generate from invoice numbers</small>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="reference_number" class="form-label">Reference Number</label>
                                    <input type="text" class="form-control @error('reference_number') is-invalid @enderror"
                                        id="reference_number" name="reference_number" value="{{ old('reference_number') }}">
                                    @error('reference_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes"
                                        rows="3" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Create Ledger Entry</button>
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}"
                                        class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Select all functionality
            document.getElementById('select-all').addEventListener('change', function () {
                const checkboxes = document.querySelectorAll('.invoice-checkbox');
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateTotal();
            });

            // Update total when checkboxes change
            document.querySelectorAll('.invoice-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', updateTotal);
            });

            function updateTotal() {
                let total = 0;
                document.querySelectorAll('.invoice-checkbox:checked').forEach(checkbox => {
                    total += parseFloat(checkbox.dataset.amount);
                });
                document.getElementById('selected-total').textContent = '£' + total.toFixed(2);
            }
        </script>
    @endpush
@endsection