@extends('layouts.app')

@section('title', 'View Ledger Entry')

@section('page-title', 'Ledger Entry - ' . $driver->name)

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
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">View Entry</li>
@endsection

@push('styles')
<style>
    .ledger-table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .ledger-table {
        font-size: 0.75rem;
        min-width: 1000px;
    }
    .ledger-table th {
        font-size: 0.7rem;
        padding: 0.5rem 0.4rem !important;
        white-space: nowrap;
        background: #f8f9fa;
    }
    .ledger-table td {
        padding: 0.5rem 0.4rem !important;
        vertical-align: middle;
    }
    .ledger-table .badge {
        font-size: 0.65rem;
        padding: 0.2rem 0.4rem;
    }
    .ledger-table small {
        font-size: 0.68rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2" style="background-color: var(--card-bg);">
            <h5 class="mb-0">Ledger Entry Details</h5>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.print', [$driver->id, $ledgerEntry->id]) : (auth()->user()->isManager() ? route('manager.drivers.ledger.print', [$driver->id, $ledgerEntry->id]) : route('employee.drivers.ledger.print', [$driver->id, $ledgerEntry->id])) }}" 
                   class="btn btn-info btn-sm" target="_blank">
                    <i class="bi bi-printer me-2"></i>Print
                </a>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" 
                   class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Driver Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted mb-2">Driver Information</h6>
                    <p class="mb-1"><strong>Name:</strong> {{ $driver->name }}</p>
                    @if($driver->phone)
                        <p class="mb-1"><strong>Phone:</strong> {{ $driver->phone }}</p>
                    @endif
                    @if($driver->email)
                        <p class="mb-0"><strong>Email:</strong> {{ $driver->email }}</p>
                    @endif
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted mb-2">Ledger Entry Details</h6>
                    <p class="mb-1"><strong>Entry Date:</strong> {{ $ledgerEntry->created_at->format('d-m-Y') }}</p>
                    @if($ledgerEntry->booking)
                        <p class="mb-1"><strong>Booking:</strong> {{ $ledgerEntry->booking->booking_number }}</p>
                    @endif
                    @if($ledgerEntry->reference_number)
                        <p class="mb-0"><strong>Reference:</strong> {{ $ledgerEntry->reference_number }}</p>
                    @endif
                </div>
            </div>

            <!-- Transaction Table -->
            <div class="ledger-table-container">
                <table class="table table-bordered table-hover ledger-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 7%; white-space: nowrap;">Date</th>
                            <th style="width: 22%;">Description</th>
                            <th style="width: 8%;">Category</th>
                            <th style="width: 8%;">Period</th>
                            <th style="width: 8%;" class="text-end">Amount</th>
                            <th style="width: 8%;" class="text-end">Right Off</th>
                            <th style="width: 10%;" class="text-end">Security</th>
                            <th style="width: 9%;" class="text-end">Paid</th>
                            <th style="width: 9%;" class="text-end">Unpaid</th>
                            <th style="width: 9%;" class="text-end">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactionRows ?? [] as $row)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                                <td>
                                    <div class="fw-medium">{{ $row['description'] }}</div>
                                    @if(isset($row['car_info']) && $row['car_info'] != 'N/A')
                                        <small class="text-muted d-block">Car: {{ $row['car_info'] }}</small>
                                    @endif
                                    @if(isset($row['invoice_number']) && $row['invoice_number'] != 'N/A')
                                        <small class="text-info d-block">For Invoice: {{ $row['invoice_number'] }}</small>
                                    @endif
                                    @if(isset($row['penalty_amount']) && $row['penalty_amount'] > 0)
                                        <small class="text-danger d-block">Penalty: £{{ number_format($row['penalty_amount'], 2) }}</small>
                                    @endif
                                    @if(isset($row['penalty_details']) && count($row['penalty_details']) > 0)
                                        @foreach($row['penalty_details'] as $penaltyDetail)
                                            <small class="text-warning d-block">
                                                <i class="bi bi-exclamation-triangle"></i> {{ $penaltyDetail['label'] }}: £{{ number_format($penaltyDetail['amount'], 2) }}
                                                @if($penaltyDetail['reason'])
                                                    <span class="text-muted">({{ Str::limit($penaltyDetail['reason'], 40) }})</span>
                                                @endif
                                            </small>
                                        @endforeach
                                        @if(isset($row['unpaid_penalty']) && $row['unpaid_penalty'] > 0)
                                            <small class="text-danger d-block fw-bold">
                                                <i class="bi bi-clock-history"></i> Unpaid Penalties: £{{ number_format($row['unpaid_penalty'], 2) }}
                                            </small>
                                        @endif
                                    @elseif(isset($row['penalty']) && $row['penalty'] > 0)
                                        <small class="text-warning d-block">
                                            <i class="bi bi-exclamation-triangle"></i> Penalty: £{{ number_format($row['penalty'], 2) }}
                                            @if(isset($row['unpaid_penalty']) && $row['unpaid_penalty'] > 0)
                                                <span class="text-danger fw-bold">(Unpaid: £{{ number_format($row['unpaid_penalty'], 2) }})</span>
                                            @endif
                                        </small>
                                    @endif
                                    @if(isset($row['unpaid_for_invoice']) && $row['unpaid_for_invoice'] > 0)
                                        <small class="text-danger d-block">
                                            <i class="bi bi-clock-history"></i> Unpaid Balance: £{{ number_format($row['unpaid_for_invoice'], 2) }}
                                            <span class="badge bg-danger ms-1">Deducted from Security</span>
                                        </small>
                                    @endif
                                    @if(isset($row['invoice_subtotal']) || isset($row['invoice_total']))
                                        <small class="text-muted d-block">
                                            Base Rent: £{{ number_format($row['invoice_subtotal'] ?? 0, 2) }}
                                            @if(isset($row['penalty']) && $row['penalty'] > 0)
                                                | Penalties: £{{ number_format($row['penalty'], 2) }}
                                            @endif
                                        </small>
                                        <small class="text-primary d-block fw-bold">
                                            <i class="bi bi-receipt"></i> Total Invoice: £{{ number_format($row['invoice_total'] ?? $row['invoice_subtotal'] ?? 0, 2) }}
                                        </small>
                                        @php
                                            // Calculate correct cash paid amount
                                            // Priority: If invoice is fully settled (unpaid = 0), cash paid = total - right_off
                                            // Otherwise use the actual cash_paid_for_invoice from payments
                                            $invoiceTotal = $row['invoice_total'] ?? $row['invoice_subtotal'] ?? 0;
                                            $rightOff = $row['right_off_for_invoice'] ?? 0;
                                            $unpaid = $row['unpaid_for_invoice'] ?? 0;
                                            
                                            // If fully paid (unpaid = 0), calculate: paid = total - right_off
                                            if ($unpaid == 0 && $invoiceTotal > 0) {
                                                $cashPaid = max(0, $invoiceTotal - $rightOff);
                                            } else {
                                                // Use cash_paid_for_invoice from payments
                                                $cashPaid = $row['cash_paid_for_invoice'] ?? $row['display_paid_for_invoice'] ?? 0;
                                            }
                                        @endphp
                                        @if($cashPaid > 0)
                                            <small class="text-success d-block">
                                                <i class="bi bi-cash-coin"></i> Cash Paid: £{{ number_format($cashPaid, 2) }}
                                            </small>
                                        @endif
                                        @if($rightOff > 0)
                                            <small class="text-warning d-block">
                                                <i class="bi bi-x-circle"></i> Right Off: £{{ number_format($rightOff, 2) }}
                                            </small>
                                        @endif
                                    @endif
                                    @if(isset($row['invoice_status']))
                                        <small class="d-block">
                                            <span class="badge 
                                                @if($row['invoice_status'] == 'paid') bg-success
                                                @elseif($row['invoice_status'] == 'overdue') bg-danger
                                                @elseif($row['invoice_status'] == 'sent') bg-warning
                                                @else bg-secondary
                                                @endif">
                                                {{ ucfirst($row['invoice_status']) }}
                                            </span>
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($row['category'] == 'Security Deposit') bg-success
                                        @elseif($row['category'] == 'Weekly Rent') bg-primary
                                        @elseif($row['category'] == 'Payment') bg-info
                                        @elseif($row['category'] == 'Repairs & Maintenance') bg-warning
                                        @elseif($row['category'] == 'Extra Mileage') bg-secondary
                                        @else bg-dark
                                        @endif">
                                        {{ $row['category'] }}
                                    </span>
                                </td>
                                <td>
                                    @if($row['period'] != 'N/A')
                                        <span class="badge bg-info">{{ $row['period'] }}</span>
                                        <br><small class="text-muted">{{ $row['period_dates'] }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($row['debit'] > 0)
                                        <span class="text-danger fw-semibold">£{{ number_format($row['debit'], 2) }}</span>
                                    @elseif($row['credit'] > 0)
                                        <span class="text-success fw-semibold">-£{{ number_format($row['credit'], 2) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    {{-- Right Off only shows for Payment rows, not Invoice rows --}}
                                    @if(isset($row['right_off_amount']) && $row['right_off_amount'] > 0 && $row['category'] == 'Payment')
                                        <span class="fw-medium text-warning" title="{{ $row['right_off_reason'] ?? 'Written off' }}">
                                            £{{ number_format($row['right_off_amount'], 2) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <span class="fw-medium">£{{ number_format($row['security_deposit'], 2) }}</span>
                                </td>
                                <td class="text-end">
                                    <span class="fw-medium text-success">£{{ number_format($row['paid_amount'], 2) }}</span>
                                </td>
                                <td class="text-end">
                                    <span class="fw-medium text-danger">£{{ number_format($row['unpaid_amount'], 2) }}</span>
                                </td>
                                <td class="text-end">
                                    @php
                                        // Minus sign sirf tab show hoga jab unpaid invoices ya unpaid penalties hain
                                        $hasUnpaidInvoice = isset($row['invoice_status']) && in_array($row['invoice_status'], ['unpaid', 'sent', 'overdue']);
                                        $hasUnpaidPenalty = isset($row['penalty']) && $row['penalty'] > 0 && (!isset($row['invoice_status']) || $row['invoice_status'] != 'paid');
                                        $showMinus = ($row['balance'] < 0) && ($hasUnpaidInvoice || $hasUnpaidPenalty || $row['unpaid_amount'] > 0);
                                    @endphp
                                    <span class="fw-bold" style="color: {{ $row['balance'] >= 0 ? '#28a745' : '#dc3545' }};">
                                        @if($showMinus)
                                            -£{{ number_format(abs($row['balance']), 2) }}
                                        @else
                                            £{{ number_format($row['balance'], 2) }}
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="bi bi-journal-text" style="font-size: 3rem; color: var(--body-text); opacity: 0.3;"></i>
                                    <p class="text-muted mt-2">No transactions found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            @if(!empty($transactionRows))
                @php
                    $lastRow = end($transactionRows);
                    $finalBalance = $lastRow['balance'] ?? $ledgerEntry->balance;
                    $finalSecurityDeposit = $lastRow['security_deposit'] ?? 0;
                    $finalPaidAmount = $lastRow['paid_amount'] ?? 0;
                    $finalUnpaidAmount = $lastRow['unpaid_amount'] ?? 0;
                @endphp
                <div class="row mt-4">
                    <div class="col-md-6 offset-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title mb-3">Summary</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Security Deposit:</span>
                                    <strong>£{{ number_format($finalSecurityDeposit, 2) }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Paid Amount:</span>
                                    <strong class="text-success">£{{ number_format($finalPaidAmount, 2) }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Unpaid Amount:</span>
                                    <strong class="text-danger">£{{ number_format($finalUnpaidAmount, 2) }}</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span><strong>Balance:</strong></span>
                                    @php
                                        // Minus sign sirf tab show hoga jab unpaid invoices ya unpaid penalties hain
                                        $showMinus = ($finalBalance < 0) && ($finalUnpaidAmount > 0);
                                    @endphp
                                    <strong style="color: {{ $finalBalance >= 0 ? '#28a745' : '#dc3545' }}; font-size: 1.1rem;">
                                        @if($showMinus)
                                            -£{{ number_format(abs($finalBalance), 2) }}
                                        @else
                                            £{{ number_format($finalBalance, 2) }}
                                        @endif
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

