@extends('layouts.app')

@section('title', 'Consolidated Ledger')
@section('page-title', 'Consolidated Ledger - All Drivers')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Dashboard</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Consolidated Ledger</li>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white">
                        <h6 class="card-subtitle mb-2 text-white-50">Total Balance</h6>
                        <h3 class="mb-0">£{{ number_format($totalBalance, 2) }}</h3>
                        <small class="text-white-50 d-block mt-1">
                            (Debit: £{{ number_format($totalDebits, 2) }} - Credit: £{{ number_format($totalCredits, 2) }})
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-white">
                        <h6 class="card-subtitle mb-2 text-white-50">Total Debits (Invoices)</h6>
                        <h3 class="mb-0">£{{ number_format($totalDebits, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body text-white">
                        <h6 class="card-subtitle mb-2 text-white-50">Total Credits (Receipts)</h6>
                        <h3 class="mb-0">£{{ number_format($totalCredits, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form method="GET"
                            action="{{ auth()->user()->isAdmin() ? route('admin.ledger.consolidated') : (auth()->user()->isManager() ? route('manager.ledger.consolidated') : route('employee.ledger.consolidated')) }}"
                            class="row g-3">
                            <div class="col-md-4">
                                <label for="driver_id" class="form-label">Filter by Driver</label>
                                <select class="form-select" id="driver_id" name="driver_id" onchange="this.form.submit()">
                                    <option value="">All Drivers</option>
                                    @foreach($allDrivers as $drv)
                                        <option value="{{ $drv->id }}" {{ $driverFilter == $drv->id ? 'selected' : '' }}>
                                            {{ $drv->name }} - {{ $drv->phone }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if($driverFilter)
                                <div class="col-md-2 d-flex align-items-end">
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.ledger.consolidated') : (auth()->user()->isManager() ? route('manager.ledger.consolidated') : route('employee.ledger.consolidated')) }}"
                                        class="btn btn-outline-secondary w-100">
                                        <i class="bi bi-x-circle me-1"></i>Clear Filter
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Driver Summary -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                        <h5 class="mb-0">Summary by Driver{{ $driverFilter ? ' (Filtered)' : '' }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Driver</th>
                                        <th>Phone</th>
                                        <th class="text-end">Total Debits (Invoices)</th>
                                        <th class="text-end">Total Credits (Receipts)</th>
                                        <th class="text-end">Balance</th>
                                        <th class="text-center">Invoices</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($driverSummary as $summary)
                                        <tr>
                                            <td>
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $summary['driver']->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $summary['driver']->id) : route('employee.drivers.show', $summary['driver']->id)) }}"
                                                    class="text-decoration-none fw-medium">
                                                    {{ $summary['driver']->name }}
                                                </a>
                                            </td>
                                            <td>{{ $summary['driver']->phone }}</td>
                                            <td class="text-end text-danger fw-semibold">
                                                £{{ number_format($summary['total_debits'], 2) }}</td>
                                            <td class="text-end text-success fw-semibold">
                                                £{{ number_format($summary['total_credits'], 2) }}</td>
                                            <td class="text-end fw-bold"
                                                style="color: {{ $summary['balance'] >= 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                                £{{ number_format($summary['balance'], 2) }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">{{ $summary['invoice_count'] }} Total</span>
                                                <span class="badge bg-success">{{ $summary['paid_invoice_count'] }} Paid</span>
                                                <span class="badge bg-warning">{{ $summary['pending_invoice_count'] }}
                                                    Pending</span>
                                            </td>
                                            <td>
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $summary['driver']->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $summary['driver']->id) : route('employee.drivers.ledger.index', $summary['driver']->id)) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-journal-text me-1"></i>View Ledger
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">No drivers found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Ledger Entries -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center"
                        style="background-color: var(--card-bg);">
                        <h5 class="mb-0">Detailed Ledger Entries (Based on Invoices)</h5>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                                <i class="bi bi-printer me-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="ledgerTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Driver</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Reference</th>
                                        <th>Status</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Credit</th>
                                        <th class="text-end">Balance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ledgerData as $entry)
                                        <tr data-driver-id="{{ $entry['driver']->id }}"
                                            data-type="{{ strtolower($entry['type']) }}"
                                            data-date="{{ $entry['date']->format('Y-m-d') }}"
                                            data-status="{{ strtolower($entry['status'] ?? '') }}">
                                            <td>{{ $entry['date']->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $entry['driver']->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $entry['driver']->id) : route('employee.drivers.show', $entry['driver']->id)) }}"
                                                    class="text-decoration-none">
                                                    {{ $entry['driver']->name }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($entry['type'] == 'Invoice')
                                                    <span class="badge bg-danger">Invoice</span>
                                                @else
                                                    <span class="badge bg-success">Receipt</span>
                                                @endif
                                            </td>
                                            <td>{{ $entry['description'] }}</td>
                                            <td>
                                                <small>{{ $entry['reference'] }}</small>
                                            </td>
                                            <td>
                                                @if($entry['type'] == 'Invoice')
                                                    @if($entry['status'] == 'paid')
                                                        <span class="badge bg-success">Paid</span>
                                                    @elseif($entry['status'] == 'overdue')
                                                        <span class="badge bg-danger">Overdue</span>
                                                    @elseif($entry['status'] == 'sent')
                                                        <span class="badge bg-info">Sent</span>
                                                    @else
                                                        <span class="badge bg-secondary">Draft</span>
                                                    @endif
                                                @else
                                                    @if($entry['status'] == 'paid')
                                                        <span class="badge bg-success">Paid</span>
                                                    @else
                                                        <span class="badge bg-warning">{{ ucfirst($entry['status']) }}</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($entry['debit'] > 0)
                                                    <span
                                                        class="text-danger fw-semibold">£{{ number_format($entry['debit'], 2) }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($entry['credit'] > 0)
                                                    <span
                                                        class="text-success fw-semibold">£{{ number_format($entry['credit'], 2) }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <span class="fw-bold"
                                                    style="color: {{ $entry['balance'] >= 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                                    £{{ number_format($entry['balance'], 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($entry['type'] == 'Invoice' && isset($entry['invoice']))
                                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.show', [$entry['driver']->id, $entry['invoice']->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.show', [$entry['driver']->id, $entry['invoice']->id]) : route('employee.drivers.invoices.show', [$entry['driver']->id, $entry['invoice']->id])) }}"
                                                        class="btn btn-sm btn-outline-info">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                @elseif(isset($entry['payment']))
                                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.show', [$entry['driver']->id, $entry['payment']->id]) : (auth()->user()->isManager() ? route('manager.drivers.payments.show', [$entry['driver']->id, $entry['payment']->id]) : route('employee.drivers.payments.show', [$entry['driver']->id, $entry['payment']->id])) }}"
                                                        class="btn btn-sm btn-outline-info">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-4">
                                                <i class="bi bi-journal-text"
                                                    style="font-size: 3rem; color: var(--body-text); opacity: 0.3;"></i>
                                                <p class="text-muted mt-2">No ledger entries found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold" style="background-color: var(--sidebar-hover);">
                                        <td colspan="6" class="text-end">Totals:</td>
                                        <td class="text-end text-danger">£{{ number_format($totalDebits, 2) }}</td>
                                        <td class="text-end text-success">£{{ number_format($totalCredits, 2) }}</td>
                                        <td class="text-end"
                                            style="color: {{ $totalBalance >= 0 ? 'var(--bs-danger)' : 'var(--bs-success)' }};">
                                            £{{ number_format($totalBalance, 2) }}
                                        </td>
                                        <td></td>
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
            $(document).ready(function () {
                // Custom filter functions
                var typeFilter = '';
                var statusFilter = '';
                var dateRangeFilter = '';

                $.fn.dataTable.ext.search.push(
                    function (settings, data, dataIndex) {
                        if (settings.nTable.id !== 'ledgerTable') {
                            return true;
                        }

                        var row = $('#ledgerTable').DataTable().row(dataIndex).node();
                        var type = $(row).data('type');
                        var status = $(row).data('status');
                        var date = $(row).data('date');

                        // Type filter
                        if (typeFilter !== '' && typeFilter !== 'all' && type !== typeFilter) {
                            return false;
                        }

                        // Status filter
                        if (statusFilter !== '' && statusFilter !== 'all' && status !== statusFilter) {
                            return false;
                        }

                        // Date range filter
                        if (dateRangeFilter !== '' && dateRangeFilter !== 'all' && date) {
                            var rowDate = new Date(date);
                            var today = new Date();
                            var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));

                            if (dateRangeFilter === 'today' && daysDiff !== 0) return false;
                            if (dateRangeFilter === 'week' && daysDiff > 7) return false;
                            if (dateRangeFilter === 'month' && daysDiff > 30) return false;
                            if (dateRangeFilter === 'year' && daysDiff > 365) return false;
                        }

                        return true;
                    }
                );

                // Initialize DataTable
                var table = $('#ledgerTable').DataTable({
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                    order: [[0, 'desc']], // Sort by date descending
                    columnDefs: [
                        { orderable: false, targets: [9] }, // Disable sorting on Actions
                        { targets: '_all', className: 'text-nowrap' } // Single line for all columns
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search ledger entries...",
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
                        emptyTable: "No ledger entries found."
                    },
                    dom: '<"row mb-3"<"col-sm-12 col-md-6"<"d-flex align-items-center flex-wrap"<l><"#filterDropdownContainer">>><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    initComplete: function () {
                        var filterHtml = `
                        <div class="d-flex gap-2 flex-wrap">
                            <select class="table-filter-dropdown" id="typeFilter">
                                <option value="all">All Types</option>
                                <option value="invoice">Invoice</option>
                                <option value="payment">Receipt</option>
                            </select>
                            <select class="table-filter-dropdown" id="statusFilter">
                                <option value="all">All Status</option>
                                <option value="paid">Paid</option>
                                <option value="sent">Sent</option>
                                <option value="overdue">Overdue</option>
                                <option value="draft">Draft</option>
                            </select>
                            <select class="table-filter-dropdown" id="dateRangeFilter">
                                <option value="all">All Dates</option>
                                <option value="today">Today</option>
                                <option value="week">Last 7 Days</option>
                                <option value="month">Last 30 Days</option>
                                <option value="year">Last Year</option>
                            </select>
                        </div>
                    `;
                        $('#filterDropdownContainer').html(filterHtml);

                        $('#typeFilter').on('change', function () {
                            typeFilter = $(this).val();
                            table.draw();
                        });

                        $('#statusFilter').on('change', function () {
                            statusFilter = $(this).val();
                            table.draw();
                        });

                        $('#dateRangeFilter').on('change', function () {
                            dateRangeFilter = $(this).val();
                            table.draw();
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection