@extends('layouts.app')

@section('title', 'Edit Weekly Mileage Report')
@section('page-title', 'Edit Weekly Mileage Report - ' . $driver->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.reports.index', $driver->id) : route('employee.drivers.reports.index', $driver->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Mileage Reports</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Report</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Weekly Mileage Report</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Driver:</strong> {{ $driver->name }}<br>
                        <strong>Car:</strong> {{ $report->car->make_model }} ({{ $report->car->registration_number }})
                    </div>

                    <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.update', [$driver->id, $report->id]) : (auth()->user()->isManager() ? route('manager.drivers.reports.update', [$driver->id, $report->id]) : route('employee.drivers.reports.update', [$driver->id, $report->id])) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="week_start_date" class="form-label">Week Start Date <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control @error('week_start_date') is-invalid @enderror" 
                                       id="week_start_date" 
                                       name="week_start_date" 
                                       value="{{ old('week_start_date', $report->week_start_date->format('Y-m-d')) }}"
                                       required>
                                @error('week_start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="week_end_date" class="form-label">Week End Date <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control @error('week_end_date') is-invalid @enderror" 
                                       id="week_end_date" 
                                       name="week_end_date" 
                                       value="{{ old('week_end_date', $report->week_end_date->format('Y-m-d')) }}"
                                       required>
                                @error('week_end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="invoice_id" class="form-label">Invoice (Optional)</label>
                                <select class="form-select @error('invoice_id') is-invalid @enderror" 
                                        id="invoice_id" 
                                        name="invoice_id">
                                    <option value="">Select Invoice (Optional)</option>
                                    @foreach($invoices as $invoice)
                                        <option value="{{ $invoice->id }}" {{ old('invoice_id', $report->invoice_id) == $invoice->id ? 'selected' : '' }}>
                                            {{ $invoice->invoice_number }} - {{ $invoice->invoice_date ? $invoice->invoice_date->format('d M Y') : 'N/A' }} 
                                            ({{ ucfirst($invoice->status) }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Select the invoice this mileage report is for (optional)</small>
                                @error('invoice_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="weekly_mileage" class="form-label">Weekly Mileage (miles) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('weekly_mileage') is-invalid @enderror" 
                                       id="weekly_mileage" 
                                       name="weekly_mileage" 
                                       value="{{ old('weekly_mileage', $report->weekly_mileage) }}" 
                                       min="0"
                                       placeholder="0"
                                       required>
                                @error('weekly_mileage')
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
                                      placeholder="Any additional notes about this week's mileage...">{{ old('notes', $report->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Report</button>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.reports.index', $driver->id) : route('employee.drivers.reports.index', $driver->id)) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Wait for jQuery and Select2 to be available
if (typeof jQuery !== 'undefined') {
    jQuery(document).ready(function($) {
        // Initialize Select2 for invoice selection
        if ($('#invoice_id').length) {
            $('#invoice_id').select2({
                theme: 'bootstrap-5',
                placeholder: 'Select Invoice (Optional)',
                allowClear: true,
                width: '100%'
            });
        }
    });
}
</script>
@endpush
@endsection

