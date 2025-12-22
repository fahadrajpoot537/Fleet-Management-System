@extends('layouts.app')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details - ' . $payment->payment_number)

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
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Payments</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Payment Details</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center"
                        style="background-color: var(--card-bg);">
                        <h5 class="mb-0">Payment #{{ $payment->payment_number }}</h5>
                        <div>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.edit', [$driver->id, $payment->id]) : (auth()->user()->isManager() ? route('manager.drivers.payments.edit', [$driver->id, $payment->id]) : route('employee.drivers.payments.edit', [$driver->id, $payment->id])) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit Payment">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Basic Information -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Driver</label>
                                <div class="fw-medium">{{ $payment->driver->name }}</div>
                                <small class="text-muted">{{ $payment->driver->phone }}</small>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Payment Type</label>
                                <div>
                                    <span class="badge bg-info">{{ ucfirst($payment->payment_type) }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Payment Date</label>
                                <div class="fw-medium">{{ $payment->payment_date->format('M d, Y') }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Due Date</label>
                                <div class="fw-medium">{{ $payment->due_date->format('M d, Y') }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block mb-1">Status</label>
                                <div>
                                    @if($payment->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($payment->status == 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($payment->status == 'overdue')
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-secondary">Right-Off</span>
                                    @endif
                                </div>
                            </div>
                            @if($payment->paid_date)
                                <div class="col-md-6">
                                    <label class="small text-muted d-block mb-1">Paid Date</label>
                                    <div class="fw-medium text-success">{{ $payment->paid_date->format('M d, Y') }}</div>
                                </div>
                            @endif
                            @if($payment->booking)
                                <div class="col-md-6">
                                    <label class="small text-muted d-block mb-1">Booking</label>
                                    <div>
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.show', $payment->booking->id) : (auth()->user()->isManager() ? route('manager.bookings.show', $payment->booking->id) : route('employee.bookings.show', $payment->booking->id)) }}"
                                            class="text-decoration-none">
                                            {{ $payment->booking->booking_number }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                            @if($payment->invoice)
                                <div class="col-md-6">
                                    <label class="small text-muted d-block mb-1">Invoice</label>
                                    <div>
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.show', [$driver->id, $payment->invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.show', [$driver->id, $payment->invoice->id]) : route('employee.drivers.invoices.show', [$driver->id, $payment->invoice->id])) }}"
                                            class="text-decoration-none">
                                            {{ $payment->invoice->invoice_number }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <hr>

                        <!-- Amount Breakdown -->
                        <div class="mb-4">
                            <h6 class="mb-3"
                                style="color: var(--body-text); border-bottom: 1px solid var(--sidebar-border); padding-bottom: 0.5rem;">
                                Amount Breakdown</h6>

                            <div class="row mb-3">
                                <div class="col-md-8 offset-md-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Base Amount:</span>
                                        <span class="fw-medium">£{{ number_format($payment->base_amount, 2) }}</span>
                                    </div>
                                    @if($payment->penalty_amount > 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Penalty Amount:</span>
                                            <span class="fw-medium text-danger">+
                                                £{{ number_format($payment->penalty_amount, 2) }}</span>
                                        </div>
                                        @if($payment->penalty_reason)
                                            <div class="small text-muted mb-2 ps-3">
                                                <i class="bi bi-info-circle"></i> {{ $payment->penalty_reason }}
                                            </div>
                                        @endif
                                    @endif
                                    @if($payment->fine_amount > 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Fine Amount:</span>
                                            <span class="fw-medium text-danger">+
                                                £{{ number_format($payment->fine_amount, 2) }}</span>
                                        </div>
                                    @endif
                                    @if($payment->challan_amount > 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Challan Amount:</span>
                                            <span class="fw-medium text-danger">+
                                                £{{ number_format($payment->challan_amount, 2) }}</span>
                                        </div>
                                        @if($payment->challan_details)
                                            <div class="small text-muted mb-2 ps-3">
                                                <i class="bi bi-info-circle"></i> {{ $payment->challan_details }}
                                            </div>
                                        @endif
                                    @endif
                                    @if($payment->right_off_amount > 0)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Right-Off Amount:</span>
                                            <span class="fw-medium text-success">-
                                                £{{ number_format($payment->right_off_amount, 2) }}</span>
                                        </div>
                                        @if($payment->right_off_reason)
                                            <div class="small text-muted mb-2 ps-3">
                                                <i class="bi bi-info-circle"></i> {{ $payment->right_off_reason }}
                                            </div>
                                        @endif
                                    @endif
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold">Total Amount:</span>
                                        <span class="fw-bold"
                                            style="font-size: 1.2rem;">£{{ number_format($payment->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($payment->notes)
                            <div class="mb-3">
                                <label class="small text-muted d-block mb-1">Notes</label>
                                <div class="fw-medium">{{ $payment->notes }}</div>
                            </div>
                        @endif

                        <div class="d-flex gap-2">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}"
                                class="btn btn-secondary">Back to Payments</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection