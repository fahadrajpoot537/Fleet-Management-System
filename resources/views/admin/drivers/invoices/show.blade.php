@extends('layouts.app')

@section('title', 'Invoice Details')
@section('page-title', 'Invoice Details - ' . $invoice->invoice_number)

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
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Invoice Details</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Invoice #{{ $invoice->invoice_number }}</h5>
                    <div>
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.edit', [$driver->id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.edit', [$driver->id, $invoice->id]) : route('employee.drivers.invoices.edit', [$driver->id, $invoice->id])) }}" class="btn btn-sm btn-outline-primary" title="Edit Invoice">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="small text-muted d-block mb-1">Driver</label>
                            <div class="fw-medium">{{ $invoice->driver->name }}</div>
                            <small class="text-muted">{{ $invoice->driver->phone }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block mb-1">Invoice Date</label>
                            <div class="fw-medium">{{ $invoice->invoice_date->format('M d, Y') }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block mb-1">Period Type</label>
                            <div>
                                @if($invoice->period_type)
                                    <span class="badge bg-info">{{ ucfirst($invoice->period_type) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block mb-1">Period</label>
                            <div class="fw-medium">
                                @if($invoice->period_start_date && $invoice->period_end_date)
                                    {{ $invoice->period_start_date->format('M d, Y') }} - {{ $invoice->period_end_date->format('M d, Y') }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block mb-1">Status</label>
                            <div>
                                @if($invoice->status == 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($invoice->status == 'sent')
                                    <span class="badge bg-info">Sent</span>
                                @elseif($invoice->status == 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-danger">Overdue</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block mb-1">Due Date</label>
                            <div class="fw-medium">{{ $invoice->due_date->format('M d, Y') }}</div>
                            @if($invoice->paid_date)
                                <small class="text-success">Paid on: {{ $invoice->paid_date->format('M d, Y') }}</small>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-8 offset-md-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span class="fw-medium">Rs. {{ number_format($invoice->subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax:</span>
                                <span class="fw-medium">Rs. {{ number_format($invoice->tax, 2) }}</span>
                            </div>
                            @if($invoice->discount > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Discount:</span>
                                <span class="fw-medium text-success">- Rs. {{ number_format($invoice->discount, 2) }}</span>
                            </div>
                            @endif
                            
                            {{-- Show penalties from invoice_penalties table with Lock/Unlock toggle --}}
                            @php
                                $totalActivePenalties = 0;
                                $totalWaivedPenalties = 0;
                                $invoicePenalties = $invoice->penalties;
                            @endphp
                            @if($invoicePenalties->count() > 0)
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-2">
                                        <i class="bi bi-info-circle"></i> 
                                        Toggle checkbox to waive/restore penalties. Waived penalties are excluded from totals.
                                    </small>
                                </div>
                                @foreach($invoicePenalties as $penalty)
                                    @php
                                        $netPenalty = $penalty->is_waived ? 0 : ($penalty->amount - ($penalty->right_off_amount ?? 0));
                                        if (!$penalty->is_waived) {
                                            $totalActivePenalties += $netPenalty;
                                        } else {
                                            $totalWaivedPenalties += $penalty->amount;
                                        }
                                    @endphp
                                    <div class="d-flex justify-content-between align-items-center mb-2 penalty-row" data-penalty-id="{{ $penalty->id }}">
                                        <div class="d-flex align-items-center">
                                            <div class="form-check me-2">
                                                <input class="form-check-input penalty-toggle" 
                                                       type="checkbox" 
                                                       id="penalty_{{ $penalty->id }}"
                                                       data-driver-id="{{ $driver->id }}"
                                                       data-invoice-id="{{ $invoice->id }}"
                                                       data-penalty-id="{{ $penalty->id }}"
                                                       {{ !$penalty->is_waived ? 'checked' : '' }}
                                                       title="{{ $penalty->is_waived ? 'Click to restore penalty' : 'Click to waive penalty' }}">
                                                <label class="form-check-label" for="penalty_{{ $penalty->id }}">
                                                    <i class="bi {{ $penalty->is_waived ? 'bi-unlock text-warning' : 'bi-lock text-success' }} me-1"></i>
                                                </label>
                                            </div>
                                            <span class="{{ $penalty->is_waived ? 'text-decoration-line-through text-muted' : '' }}">
                                                Penalty: {{ $penalty->reason ?? 'No reason' }}
                                                @if($penalty->right_off_amount > 0)
                                                    <small class="text-muted">(Right-off: £{{ number_format($penalty->right_off_amount, 2) }})</small>
                                                @endif
                                                @if($penalty->is_waived)
                                                    <span class="badge bg-warning text-dark ms-1">Waived</span>
                                                @endif
                                            </span>
                                        </div>
                                        <span class="fw-medium {{ $penalty->is_waived ? 'text-muted text-decoration-line-through' : 'text-danger' }}">
                                            + £{{ number_format($penalty->amount - ($penalty->right_off_amount ?? 0), 2) }}
                                        </span>
                                    </div>
                                @endforeach
                                @if($totalWaivedPenalties > 0)
                                    <div class="alert alert-warning py-1 px-2 mb-2">
                                        <small><i class="bi bi-info-circle"></i> Waived Penalties Total: £{{ number_format($totalWaivedPenalties, 2) }} (not included in invoice)</small>
                                    </div>
                                @endif
                            @endif
                            
                            {{-- Show auto-calculated penalty (15 rs/day) from penalty_amount field --}}
                            @if(($invoice->penalty_amount ?? 0) > 0)
                                @php
                                    $daysOverdue = 0;
                                    if ($invoice->due_date && now()->greaterThan($invoice->due_date)) {
                                        $daysOverdue = \Carbon\Carbon::parse($invoice->due_date)->diffInDays(now());
                                    }
                                @endphp
                                <div class="d-flex justify-content-between mb-2">
                                    <span>
                                        Auto Penalty ({{ $invoice->daily_penalty_rate ?? 15 }} rs/day)
                                        @if($daysOverdue > 0)
                                            <small class="text-muted">({{ $daysOverdue }} days overdue)</small>
                                        @endif
                                    </span>
                                    <span class="fw-medium text-danger">+ Rs. {{ number_format($invoice->penalty_amount, 2) }}</span>
                                </div>
                            @endif
                            
                            {{-- Show payments with manual penalties --}}
                            @if($invoice->payments && $invoice->payments->count() > 0)
                                @foreach($invoice->payments as $payment)
                                    @php
                                        // Calculate manual penalty from payment
                                        // Payment penalty_amount includes both auto and manual
                                        // Auto penalty is already in invoice->penalty_amount
                                        // So manual penalty = payment->penalty_amount - (auto penalty for that payment)
                                        $paymentDate = \Carbon\Carbon::parse($payment->payment_date);
                                        $dueDate = $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date) : null;
                                        $autoPenaltyInPayment = 0;
                                        if ($dueDate && $paymentDate->greaterThan($dueDate)) {
                                            $days = $dueDate->diffInDays($paymentDate);
                                            $autoPenaltyInPayment = $days * 15;
                                        }
                                        $manualPenaltyInPayment = max(0, $payment->penalty_amount - $autoPenaltyInPayment);
                                    @endphp
                                    @if($manualPenaltyInPayment > 0)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>
                                            Manual Penalty (Payment: {{ $payment->payment_number }})
                                            @if($payment->penalty_reason)
                                                <small class="text-muted">({{ $payment->penalty_reason }})</small>
                                            @endif
                                        </span>
                                        <span class="fw-medium text-danger">+ Rs. {{ number_format($manualPenaltyInPayment, 2) }}</span>
                                    </div>
                                    @endif
                                @endforeach
                            @endif
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold">Total Amount:</span>
                                <span class="fw-bold" style="font-size: 1.2rem;">Rs. {{ number_format($invoice->total_amount, 2) }}</span>
                            </div>
                            @if($totalPaidAmount > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Paid Amount:</span>
                                <span class="fw-medium text-success">- Rs. {{ number_format($totalPaidAmount, 2) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Remaining Balance:</span>
                                <span class="fw-bold" style="font-size: 1.2rem; color: {{ $remainingBalance > 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                    Rs. {{ number_format($remainingBalance, 2) }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($invoice->notes)
                    <div class="mb-3">
                        <label class="small text-muted d-block mb-1">Notes</label>
                        <div class="fw-medium">{{ $invoice->notes }}</div>
                    </div>
                    @endif

                    <div class="d-flex gap-2">
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.print', [$driver->id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.print', [$driver->id, $invoice->id]) : route('employee.drivers.invoices.print', [$driver->id, $invoice->id])) }}" class="btn btn-primary" target="_blank">
                            <i class="bi bi-printer me-2"></i>Print Invoice
                        </a>
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" class="btn btn-secondary">Back to Ledger</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Penalty toggle functionality (Lock/Unlock)
    const penaltyToggles = document.querySelectorAll('.penalty-toggle');
    
    penaltyToggles.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const driverId = this.dataset.driverId;
            const invoiceId = this.dataset.invoiceId;
            const penaltyId = this.dataset.penaltyId;
            const isChecked = this.checked;
            
            // Show loading state
            const row = this.closest('.penalty-row');
            row.style.opacity = '0.5';
            this.disabled = true;
            
            // Determine the route prefix based on user role
            let routePrefix = '/admin';
            @if(auth()->user()->isManager() && !auth()->user()->isAdmin())
                routePrefix = '/manager';
            @elseif(!auth()->user()->isAdmin() && !auth()->user()->isManager())
                routePrefix = '/employee';
            @endif
            
            fetch(`${routePrefix}/drivers/${driverId}/invoices/${invoiceId}/penalties/${penaltyId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show updated totals
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to toggle penalty'));
                    // Revert checkbox state
                    checkbox.checked = !isChecked;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while toggling penalty');
                // Revert checkbox state
                checkbox.checked = !isChecked;
            })
            .finally(() => {
                row.style.opacity = '1';
                checkbox.disabled = false;
            });
        });
    });
});
</script>
@endpush
