@extends('layouts.app')

@section('title', 'Driver Ledger & Invoices')
@section('page-title', 'Ledger & Invoices - ' . $driver->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $driver->name }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Ledger & Invoices</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2"
                style="background-color: var(--card-bg);">
                <h5 class="mb-0">Ledger & Invoices - {{ $driver->name }}</h5>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.auto-generate', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.auto-generate', $driver->id) : route('employee.drivers.ledger.auto-generate', $driver->id)) }}"
                        class="btn btn-warning btn-sm">
                        <i class="bi bi-magic me-2"></i>Auto Generate Ledger
                    </a>
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.create', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.invoices.create', $driver->id) : route('employee.drivers.invoices.create', $driver->id)) }}"
                        class="btn btn-success btn-sm">
                        <i class="bi bi-file-earmark-text me-2"></i>Create Invoice
                    </a>
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.create', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.create', $driver->id) : route('employee.drivers.payments.create', $driver->id)) }}"
                        class="btn btn-primary btn-sm">
                        <i class="bi bi-credit-card me-2"></i>Create Receipt
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Balance Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border shadow-sm" style="background-color: var(--card-bg);">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted" style="font-size: 0.875rem; font-weight: 500;">
                                    Total Balance</h6>
                                <h3 class="mb-0" style="color: var(--body-text); font-weight: 600;">
                                    £{{ number_format($totalBalance ?? 0, 2) }}</h3>
                                @if($paidBalance > 0)
                                    <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">
                                        (Total: £{{ number_format($totalInvoiceAmount ?? 0, 2) }} - Paid:
                                        £{{ number_format($paidBalance ?? 0, 2) }})
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border shadow-sm" style="background-color: var(--card-bg);">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted" style="font-size: 0.875rem; font-weight: 500;">
                                    Paid Balance</h6>
                                <h3 class="mb-0" style="color: var(--body-text); font-weight: 600;">
                                    £{{ number_format($paidBalance ?? 0, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border shadow-sm" style="background-color: var(--card-bg);">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted" style="font-size: 0.875rem; font-weight: 500;">
                                    Remaining Balance</h6>
                                <h3 class="mb-0" style="color: var(--body-text); font-weight: 600;">
                                    £{{ number_format($remainingBalance ?? 0, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs mb-4" id="ledgerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="ledger-tab" data-bs-toggle="tab" data-bs-target="#ledger"
                            type="button" role="tab" aria-controls="ledger" aria-selected="true">
                            <i class="bi bi-journal-text me-2"></i>Ledger
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="invoices-tab" data-bs-toggle="tab" data-bs-target="#invoices"
                            type="button" role="tab" aria-controls="invoices" aria-selected="false">
                            <i class="bi bi-file-earmark-text me-2"></i>Invoices
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}"
                            class="nav-link">
                            <i class="bi bi-credit-card me-2"></i>Receipts
                        </a>
                    </li>
                </ul>

                <!-- Tabs Content -->
                <div class="tab-content" id="ledgerTabsContent">
                    <!-- Ledger Tab -->
                    <div class="tab-pane fade show active" id="ledger" role="tabpanel" aria-labelledby="ledger-tab">
                        @php
                            // Calculate total right off for all bookings of this driver
                            $totalDriverRightOff = \App\Models\DriverPayment::where('driver_id', $driver->id)->sum('right_off_amount');
                        @endphp
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="card border-0 shadow-sm" style="background-color: var(--sidebar-hover);">
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-3">
                                                <label class="small text-muted d-block mb-1">Current Balance</label>
                                                <div class="fw-bold"
                                                    style="font-size: 1.5rem; color: {{ $currentBalance >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                                                    £{{ number_format($currentBalance, 2) }}
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted d-block mb-1">Total Debits</label>
                                                <div class="fw-semibold">
                                                    £{{ number_format($ledgerEntries->sum('debit'), 2) }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted d-block mb-1">Total Credits</label>
                                                <div class="fw-semibold">
                                                    £{{ number_format($ledgerEntries->sum('credit'), 2) }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="small text-muted d-block mb-1">Total Right Off</label>
                                                <div class="fw-semibold text-warning">
                                                    £{{ number_format($totalDriverRightOff, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Section -->
                        <div class="row mb-3" id="ledgerFilterSection">
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded"
                                    style="background-color: var(--sidebar-hover);">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                                        <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                                    </div>
                                    <select class="form-select form-select-sm" id="categoryFilterLedger"
                                        style="width: auto; min-width: 160px;">
                                        <option value="">All Categories</option>
                                        <option value="security_deposit">Security Deposit</option>
                                        <option value="weekly_rent">Weekly Rent</option>
                                        <option value="payment">Payment</option>
                                        <option value="repairs_maintenance">Repairs & Maintenance</option>
                                        <option value="extra_mileage">Extra Mileage</option>
                                        <option value="late_payment_penalty">Late Payment Penalty</option>
                                        <option value="pcn_charges">PCN Charges</option>
                                    </select>
                                    <select class="form-select form-select-sm" id="dateFilterLedger"
                                        style="width: auto; min-width: 130px;">
                                        <option value="">All Dates</option>
                                        <option value="today">Today</option>
                                        <option value="week">Last 7 Days</option>
                                        <option value="month">Last 30 Days</option>
                                        <option value="year">Last Year</option>
                                    </select>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersLedger">
                                        <i class="bi bi-x-circle me-1"></i>Clear
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" style="overflow-x: auto;">
                            <table id="ledgerEntriesTable" class="table table-bordered table-hover"
                                style="font-size: 0.75rem; white-space: nowrap;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Period</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-end">Right Off</th>
                                        <th class="text-end">Deposit</th>
                                        <th class="text-end">Paid</th>
                                        <th class="text-end">Unpaid</th>
                                        <th class="text-end">Balance</th>
                                        <th>Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ledgerEntries as $entry)
                                        @php
                                            // Get transaction rows for this booking to calculate totals
                                            $bookingRows = [];
                                            $totalRightOff = 0;
                                            if ($entry->booking) {
                                                $ledgerService = new \App\Services\LedgerService();
                                                $bookingRows = $ledgerService->getTransactionRows($entry->booking);

                                                // Calculate total right_off from all payments for this booking
                                                $totalRightOff = \App\Models\DriverPayment::where('booking_id', $entry->booking->id)
                                                    ->sum('right_off_amount');
                                            }
                                            $lastRow = !empty($bookingRows) ? end($bookingRows) : null;
                                            $finalSecurityDeposit = $lastRow['security_deposit'] ?? ($entry->booking->security_deposit ?? 0);
                                            $finalPaidAmount = $lastRow['paid_amount'] ?? 0;
                                            $finalUnpaidAmount = $lastRow['unpaid_amount'] ?? 0;
                                        @endphp
                                        <tr data-entry-date="{{ $entry->created_at->format('Y-m-d') }}"
                                            data-category="{{ strtolower($entry->category ?? '') }}">
                                            <td title="{{ $entry->created_at->format('M d, Y') }}">
                                                {{ $entry->created_at->format('d/m/y') }}</td>
                                            <td style="max-width: 200px; white-space: normal;">
                                                <div class="fw-medium" style="font-size: 0.75rem;">
                                                    {{ Str::limit($entry->description, 40) }}</div>
                                                @if($entry->booking && $entry->booking->car)
                                                    <small class="text-muted"
                                                        style="font-size: 0.65rem;">{{ $entry->booking->car->registration_number }}</small>
                                                @endif
                                            </td>
                                            <td><span class="badge bg-primary" style="font-size: 0.6rem;">Ledger</span></td>
                                            <td>
                                                @if($entry->period_type)
                                                    <span class="badge bg-info"
                                                        style="font-size: 0.6rem;">{{ ucfirst(substr($entry->period_type, 0, 1)) }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($entry->debit > 0)
                                                    <span class="text-danger">£{{ number_format($entry->debit, 0) }}</span>
                                                @elseif($entry->credit > 0)
                                                    <span class="text-success">-£{{ number_format($entry->credit, 0) }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($totalRightOff > 0)
                                                    <span class="text-warning">£{{ number_format($totalRightOff, 0) }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-end">£{{ number_format($finalSecurityDeposit, 0) }}</td>
                                            <td class="text-end"><span
                                                    class="text-success">£{{ number_format($finalPaidAmount, 0) }}</span></td>
                                            <td class="text-end"><span
                                                    class="text-danger">£{{ number_format($finalUnpaidAmount, 0) }}</span></td>
                                            <td class="text-end">
                                                <span class="fw-bold"
                                                    style="color: {{ $entry->balance >= 0 ? '#28a745' : '#dc3545' }};">
                                                    £{{ number_format($entry->balance, 0) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.show', [$driver->id, $entry->id]) : (auth()->user()->isManager() ? route('manager.drivers.ledger.show', [$driver->id, $entry->id]) : route('employee.drivers.ledger.show', [$driver->id, $entry->id])) }}"
                                                    class="btn btn-outline-primary btn-sm" title="View"
                                                    style="padding: 0.15rem 0.35rem;">
                                                    <i class="bi bi-eye" style="font-size: 0.7rem;"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center py-4">
                                                <i class="bi bi-journal-text"
                                                    style="font-size: 3rem; color: var(--body-text); opacity: 0.3;"></i>
                                                <p class="text-muted mt-2">No ledger entries found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Invoices Tab -->
                    <div class="tab-pane fade" id="invoices" role="tabpanel" aria-labelledby="invoices-tab">
                        <!-- Invoice Summary -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card border-0 shadow-sm" style="background-color: var(--sidebar-hover);">
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-4">
                                                <label class="small text-muted d-block mb-1">Total Debits (Invoices)</label>
                                                <div class="fw-bold text-danger" style="font-size: 1.5rem;">
                                                    £{{ number_format($totalInvoiceDebits ?? 0, 2) }}
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="small text-muted d-block mb-1">Total Credits
                                                    (Receipts)</label>
                                                <div class="fw-bold text-success" style="font-size: 1.5rem;">
                                                    £{{ number_format($totalInvoiceCredits ?? 0, 2) }}
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="small text-muted d-block mb-1">Balance (Based on
                                                    Invoices)</label>
                                                <div class="fw-bold"
                                                    style="font-size: 1.5rem; color: {{ ($invoiceBasedBalance ?? 0) >= 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                                    £{{ number_format($invoiceBasedBalance ?? 0, 2) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" style="overflow-x: auto;">
                            <table id="invoicesTable" class="table table-hover" style="font-size: 0.75rem;">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Date</th>
                                        <th>Period</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Credit</th>
                                        <th class="text-end">Balance</th>
                                        <th>Status</th>
                                        <th>Due</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($invoiceBreakdown ?? [] as $item)
                                        @php $invoice = $item['invoice']; @endphp
                                        <tr data-status="{{ $invoice->status }}"
                                            data-invoice-date="{{ $invoice->invoice_date->format('Y-m-d') }}">
                                            <td>
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.show', [$driver->id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.show', [$driver->id, $invoice->id]) : route('employee.drivers.invoices.show', [$driver->id, $invoice->id])) }}"
                                                    class="text-decoration-none fw-medium" style="font-size: 0.75rem;">
                                                    {{ $invoice->invoice_number }}
                                                </a>
                                            </td>
                                            <td title="{{ $invoice->invoice_date->format('M d, Y') }}">
                                                {{ $invoice->invoice_date->format('d/m/y') }}</td>
                                            <td>
                                                @if($invoice->period_type)
                                                    <span class="badge bg-info"
                                                        style="font-size: 0.6rem;">{{ ucfirst(substr($invoice->period_type, 0, 1)) }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-end"><span
                                                    class="text-danger">£{{ number_format($item['debit'], 0) }}</span></td>
                                            <td class="text-end"><span
                                                    class="text-success">£{{ number_format($item['credit'], 0) }}</span></td>
                                            <td class="text-end">
                                                <span class="fw-bold"
                                                    style="color: {{ $item['balance'] >= 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                                    £{{ number_format($item['balance'], 0) }}
                                                </span>
                                            </td>
                                            <td>
                                                <select class="form-select form-select-sm ledger-invoice-status-dropdown"
                                                    data-driver-id="{{ $driver->id }}" data-invoice-id="{{ $invoice->id }}"
                                                    style="min-width: 80px; font-size: 0.65rem; padding: 0.2rem 0.4rem;">
                                                    <option value="draft" {{ $invoice->status == 'draft' ? 'selected' : '' }}>
                                                        Draft</option>
                                                    <option value="sent" {{ $invoice->status == 'sent' ? 'selected' : '' }}>Sent
                                                    </option>
                                                    <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Paid
                                                    </option>
                                                    <option value="overdue" {{ $invoice->status == 'overdue' ? 'selected' : '' }}>
                                                        Overdue</option>
                                                </select>
                                            </td>
                                            <td title="{{ $invoice->due_date->format('M d, Y') }}">
                                                {{ $invoice->due_date->format('d/m/y') }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.show', [$driver->id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.show', [$driver->id, $invoice->id]) : route('employee.drivers.invoices.show', [$driver->id, $invoice->id])) }}"
                                                        class="btn btn-outline-info" title="View"
                                                        style="padding: 0.15rem 0.35rem;">
                                                        <i class="bi bi-eye" style="font-size: 0.7rem;"></i>
                                                    </a>
                                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.edit', [$driver->id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.edit', [$driver->id, $invoice->id]) : route('employee.drivers.invoices.edit', [$driver->id, $invoice->id])) }}"
                                                        class="btn btn-outline-primary" title="Edit"
                                                        style="padding: 0.15rem 0.35rem;">
                                                        <i class="bi bi-pencil" style="font-size: 0.7rem;"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <i class="bi bi-file-earmark-text"
                                                    style="font-size: 3rem; color: var(--body-text); opacity: 0.3;"></i>
                                                <p class="text-muted mt-2">No invoices found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold" style="background-color: var(--sidebar-hover);">
                                        <td colspan="3" class="text-end">Totals:</td>
                                        <td class="text-end text-danger">£{{ number_format($totalInvoiceDebits ?? 0, 0) }}
                                        </td>
                                        <td class="text-end text-success">£{{ number_format($totalInvoiceCredits ?? 0, 0) }}
                                        </td>
                                        <td class="text-end"
                                            style="color: {{ ($invoiceBasedBalance ?? 0) >= 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                            £{{ number_format($invoiceBasedBalance ?? 0, 0) }}
                                        </td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Global filter variables for ledger
            var ledgerCategoryFilter = '';
            var ledgerDateFilter = '';

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (settings.nTable.id !== 'ledgerEntriesTable') return true;

                var $row = $(settings.aoData[dataIndex].nTr);
                var category = $row.find('td:eq(2)').text().trim();
                var entryDate = $row.attr('data-entry-date') || '';

                // Category filter
                if (ledgerCategoryFilter) {
                    if (!category.toLowerCase().includes(ledgerCategoryFilter.toLowerCase().replace('_', ' '))) {
                        return false;
                    }
                }

                // Date filter
                if (ledgerDateFilter && entryDate) {
                    var rowDate = new Date(entryDate);
                    var today = new Date();
                    today.setHours(0, 0, 0, 0);
                    var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));

                    if (ledgerDateFilter === 'today' && daysDiff !== 0) return false;
                    if (ledgerDateFilter === 'week' && daysDiff > 7) return false;
                    if (ledgerDateFilter === 'month' && daysDiff > 30) return false;
                    if (ledgerDateFilter === 'year' && daysDiff > 365) return false;
                }

                return true;
            });

            $(document).ready(function () {
                var table = $('#ledgerEntriesTable').DataTable({
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                    order: [[0, 'asc']],
                    columnDefs: [
                        { orderable: false, targets: [10] },
                        { type: 'date', targets: [0] },
                        { targets: '_all', className: 'align-middle' }
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search ledger entries...",
                        lengthMenu: "Show _MENU_",
                        emptyTable: "No ledger entries found.",
                        paginate: {
                            first: "<i class='bi bi-chevron-double-left'></i>",
                            last: "<i class='bi bi-chevron-double-right'></i>",
                            next: "<i class='bi bi-chevron-right'></i>",
                            previous: "<i class='bi bi-chevron-left'></i>"
                        }
                    }
                });

                // Filter event handlers
                $('#categoryFilterLedger').on('change', function () {
                    ledgerCategoryFilter = $(this).val();
                    table.draw();
                });

                $('#dateFilterLedger').on('change', function () {
                    ledgerDateFilter = $(this).val();
                    table.draw();
                });

                $('#clearFiltersLedger').on('click', function () {
                    ledgerCategoryFilter = '';
                    ledgerDateFilter = '';
                    $('#categoryFilterLedger').val('');
                    $('#dateFilterLedger').val('');
                    table.draw();
                });

                // Custom filter functions for invoices
                var invoiceStatusFilter = '';
                var invoiceDateRangeFilter = '';

                $.fn.dataTable.ext.search.push(
                    function (settings, data, dataIndex) {
                        if (settings.nTable.id !== 'invoicesTable') {
                            return true;
                        }

                        var row = $('#invoicesTable').DataTable().row(dataIndex).node();
                        var status = $(row).data('status');
                        var invoiceDate = $(row).data('invoice-date');

                        // Status filter
                        if (invoiceStatusFilter !== '' && invoiceStatusFilter !== 'all' && status !== invoiceStatusFilter) {
                            return false;
                        }

                        // Date range filter
                        if (invoiceDateRangeFilter !== '' && invoiceDateRangeFilter !== 'all' && invoiceDate) {
                            var rowDate = new Date(invoiceDate);
                            var today = new Date();
                            var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));

                            if (invoiceDateRangeFilter === 'today' && daysDiff !== 0) return false;
                            if (invoiceDateRangeFilter === 'week' && daysDiff > 7) return false;
                            if (invoiceDateRangeFilter === 'month' && daysDiff > 30) return false;
                            if (invoiceDateRangeFilter === 'year' && daysDiff > 365) return false;
                        }

                        return true;
                    }
                );

                // Initialize Invoices DataTable
                var invoicesTable = $('#invoicesTable').DataTable({
                    pageLength: 15,
                    lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
                    order: [[1, 'desc']], // Sort by Date
                    columnDefs: [
                        { orderable: false, targets: [8] }, // Disable sorting on Actions
                        { targets: '_all', className: 'text-nowrap' } // Single line for all columns
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search invoices...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No entries found",
                        infoFiltered: "(filtered from _MAX_ total entries)",
                        paginate: {
                            first: "<i class='bi bi-chevron-double-left'></i>",
                            last: "<i class='bi bi-chevron-double-right'></i>",
                            next: "<i class='bi bi-chevron-right'></i>",
                            previous: "<i class='bi bi-chevron-left'></i>"
                        },
                        emptyTable: "No invoices found."
                    },
                    dom: '<"row mb-3"<"col-sm-12 col-md-6"<"d-flex align-items-center flex-wrap"<l><"#invoiceFilterDropdownContainer">>><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    initComplete: function () {
                        var filterHtml = `
                        <div class="d-flex gap-2 flex-wrap">
                            <select class="table-filter-dropdown" id="invoiceStatusFilter">
                                <option value="all">All Status</option>
                                <option value="paid">Paid</option>
                                <option value="sent">Sent</option>
                                <option value="overdue">Overdue</option>
                                <option value="draft">Draft</option>
                            </select>
                            <select class="table-filter-dropdown" id="invoiceDateRangeFilter">
                                <option value="all">All Dates</option>
                                <option value="today">Today</option>
                                <option value="week">Last 7 Days</option>
                                <option value="month">Last 30 Days</option>
                                <option value="year">Last Year</option>
                            </select>
                        </div>
                    `;
                        $('#invoiceFilterDropdownContainer').html(filterHtml);

                        $('#invoiceStatusFilter').on('change', function () {
                            invoiceStatusFilter = $(this).val();
                            invoicesTable.draw();
                        });

                        $('#invoiceDateRangeFilter').on('change', function () {
                            invoiceDateRangeFilter = $(this).val();
                            invoicesTable.draw();
                        });
                    }
                });
            });

            // Handle ledger invoice status changes
            $(document).on('change', '.ledger-invoice-status-dropdown', function () {
                var $select = $(this);
                var driverId = $select.data('driver-id');
                var invoiceId = $select.data('invoice-id');
                var newStatus = $select.val();

                $.ajax({
                    url: '/admin/drivers/' + driverId + '/invoices/' + invoiceId + '/update-status',
                    method: 'PATCH',
                    contentType: 'application/json',
                    data: JSON.stringify({ status: newStatus }),
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            text: 'Invoice status updated successfully!',
                            timer: 1500,
                            didClose: function () {
                                location.reload();
                            }
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: 'Failed to update status. Please try again.'
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection