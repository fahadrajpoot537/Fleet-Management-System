@extends('layouts.app')

@section('title', 'All Invoices')
@section('page-title', 'Invoices Management')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Invoices</li>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index', ['status' => 'pending']) : (auth()->user()->isManager() ? route('manager.invoices.index', ['status' => 'pending']) : route('employee.invoices.index', ['status' => 'pending'])) }}"
                    class="text-decoration-none" style="color: inherit;">
                    <div class="card border-0 shadow-sm stat-card h-100 {{ request('status') == 'pending' ? 'border-danger border-2' : '' }}"
                        style="cursor: pointer; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-1 small text-muted">Pending Invoices</p>
                                    <h3 class="mb-0 fw-bold text-danger">£ {{ number_format($totalPending ?? 0, 0) }}</h3>
                                    <small class="text-muted">({{ $pendingCount ?? 0 }} invoices)</small>
                                </div>
                                <i class="bi bi-exclamation-circle fs-1 text-danger"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index', ['status' => 'paid']) : (auth()->user()->isManager() ? route('manager.invoices.index', ['status' => 'paid']) : route('employee.invoices.index', ['status' => 'paid'])) }}"
                    class="text-decoration-none" style="color: inherit;">
                    <div class="card border-0 shadow-sm stat-card h-100 {{ request('status') == 'paid' ? 'border-success border-2' : '' }}"
                        style="cursor: pointer; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-1 small text-muted">Paid Invoices</p>
                                    <h3 class="mb-0 fw-bold text-success">£ {{ number_format($totalPaid ?? 0, 0) }}</h3>
                                    <small class="text-muted">({{ $paidCount ?? 0 }} invoices)</small>
                                </div>
                                <i class="bi bi-check-circle fs-1 text-success"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index') : (auth()->user()->isManager() ? route('manager.invoices.index') : route('employee.invoices.index')) }}"
                    class="text-decoration-none" style="color: inherit;">
                    <div class="card border-0 shadow-sm stat-card h-100 {{ !request('status') ? 'border-primary border-2' : '' }}"
                        style="cursor: pointer; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-1 small text-muted">Total Invoices</p>
                                    <h3 class="mb-0 fw-bold text-primary">£
                                        {{ number_format(($totalPending ?? 0) + ($totalPaid ?? 0), 0) }}</h3>
                                    <small class="text-muted">({{ ($pendingCount ?? 0) + ($paidCount ?? 0) }}
                                        invoices)</small>
                                </div>
                                <i class="bi bi-file-earmark-text fs-1 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center"
                style="background-color: var(--card-bg);">
                <h5 class="mb-0">
                    @if(request('status') == 'pending')
                        <i class="bi bi-exclamation-circle me-2 text-danger"></i>Pending Invoices
                    @elseif(request('status') == 'paid')
                        <i class="bi bi-check-circle me-2 text-success"></i>Paid Invoices
                    @else
                        <i class="bi bi-file-earmark-text me-2"></i>All Invoices
                    @endif
                </h5>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#createInvoiceModal">
                        <i class="bi bi-plus-circle me-2"></i>Create Invoice
                    </button>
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

                <!-- Filter Section -->
                <div class="row mb-3" id="invoicesFilterSection">
                    <div class="col-12">
                        <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded" style="background-color: var(--sidebar-hover);">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                                <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                            </div>
                            <select class="form-select form-select-sm" id="statusFilterInvoices" style="width: auto; min-width: 130px;">
                                <option value="">All Status</option>
                                <option value="draft">Draft</option>
                                <option value="sent">Sent</option>
                                <option value="paid">Paid</option>
                                <option value="overdue">Overdue</option>
                            </select>
                            <select class="form-select form-select-sm" id="dateFilterInvoices" style="width: auto; min-width: 130px;">
                                <option value="">All Dates</option>
                                <option value="today">Today</option>
                                <option value="week">Last 7 Days</option>
                                <option value="month">Last 30 Days</option>
                                <option value="year">Last Year</option>
                            </select>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersInvoices">
                                <i class="bi bi-x-circle me-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="invoicesTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Driver</th>
                                <th>Car</th>
                                <th>Invoice Date</th>
                                <th>Due Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $invoice)
                                <tr data-status="{{ $invoice->status }}"
                                    data-invoice-date="{{ $invoice->invoice_date ? $invoice->invoice_date->format('Y-m-d') : '' }}">
                                    <td>
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.show', [$invoice->driver_id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.show', [$invoice->driver_id, $invoice->id]) : route('employee.drivers.invoices.show', [$invoice->driver_id, $invoice->id])) }}"
                                            class="text-decoration-none fw-medium">
                                            {{ $invoice->invoice_number }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($invoice->driver)
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $invoice->driver_id) : (auth()->user()->isManager() ? route('manager.drivers.show', $invoice->driver_id) : route('employee.drivers.show', $invoice->driver_id)) }}"
                                                class="text-decoration-none" style="color: var(--body-text);">
                                                {{ $invoice->driver->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($invoice->car)
                                            <small>{{ $invoice->car->make_model }}</small>
                                            <br>
                                            <small class="text-muted">{{ $invoice->car->registration_number }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small title="{{ $invoice->invoice_date ? $invoice->invoice_date->format('M d, Y') : '-' }}">{{ $invoice->invoice_date ? $invoice->invoice_date->format('d/m/y') : '-' }}</small>
                                    </td>
                                    <td>
                                        @if($invoice->due_date)
                                            @if($invoice->status != 'paid' && $invoice->due_date < now())
                                                <small class="text-danger" title="{{ $invoice->due_date->format('M d, Y') }}">{{ $invoice->due_date->format('d/m/y') }} <i class="bi bi-exclamation-circle"></i></small>
                                            @else
                                                <small title="{{ $invoice->due_date->format('M d, Y') }}">{{ $invoice->due_date->format('d/m/y') }}</small>
                                            @endif
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <small class="fw-bold">£{{ number_format($invoice->total_amount, 0) }}</small>
                                    </td>
                                        <td>
                                        <select class="form-select form-select-sm invoice-status-dropdown"
                                            data-invoice-id="{{ $invoice->id }}" data-driver-id="{{ $invoice->driver_id }}" style="max-width: 100px; font-size: 0.7rem;">
                                            <option value="draft" {{ $invoice->status == 'draft' ? 'selected' : '' }}>Draft
                                            </option>
                                            <option value="sent" {{ $invoice->status == 'sent' ? 'selected' : '' }}>Sent</option>
                                            <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="overdue" {{ $invoice->status == 'overdue' ? 'selected' : '' }}>Overdue
                                            </option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.show', [$invoice->driver_id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.show', [$invoice->driver_id, $invoice->id]) : route('employee.drivers.invoices.show', [$invoice->driver_id, $invoice->id])) }}"
                                                class="btn btn-outline-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.print', [$invoice->driver_id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.print', [$invoice->driver_id, $invoice->id]) : route('employee.drivers.invoices.print', [$invoice->driver_id, $invoice->id])) }}"
                                                class="btn btn-outline-secondary" title="Print" target="_blank">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.edit', [$invoice->driver_id, $invoice->id]) : (auth()->user()->isManager() ? route('manager.drivers.invoices.edit', [$invoice->driver_id, $invoice->id]) : route('employee.drivers.invoices.edit', [$invoice->driver_id, $invoice->id])) }}"
                                                class="btn btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if($invoice->status != 'paid')
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.create', $invoice->driver_id) : (auth()->user()->isManager() ? route('manager.drivers.payments.create', $invoice->driver_id) : route('employee.drivers.payments.create', $invoice->driver_id)) }}?invoice_id={{ $invoice->id }}"
                                                    class="btn btn-outline-success" title="Record Payment">
                                                    <i class="bi bi-cash"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $invoices->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Create Invoice Modal (same as dashboard) -->
    <div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-labelledby="createInvoiceModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createInvoiceModalLabel"><i class="bi bi-file-earmark-plus me-2"></i>Create
                        Invoice</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form
                    action="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.store', 0) : (auth()->user()->isManager() ? route('manager.drivers.invoices.store', 0) : route('employee.drivers.invoices.store', 0)) }}"
                    method="POST" id="quickInvoiceForm">
                    @csrf
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_invoice_type" class="form-label">Bill To <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="modal_invoice_type" name="invoice_type" required>
                                    <option value="driver" selected>Driver</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="insurance_company">Insurance Company</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="modal_invoice_date" class="form-label">Invoice Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="modal_invoice_date" name="invoice_date"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="row" id="modal_driverSelectionRow">
                            <div class="col-md-12 mb-3">
                                <label for="modal_driver_id" class="form-label">Select Driver <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="modal_driver_id" name="driver_id" required>
                                    <option value="">Search and select driver...</option>
                                    @foreach(\App\Models\Driver::orderBy('name')->get() as $drv)
                                        <option value="{{ $drv->id }}">{{ $drv->name }} - {{ $drv->phone }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_car_id" class="form-label">Select Car</label>
                                <select class="form-select" id="modal_car_id" name="car_id">
                                    <option value="">Search and select car...</option>
                                    @foreach(\App\Models\Car::orderBy('make_model')->get() as $car)
                                        <option value="{{ $car->id }}">{{ $car->make_model }} - {{ $car->registration_number }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="modal_challan_number" class="form-label">PCN/Challan Number</label>
                                <input type="text" class="form-control" id="modal_challan_number" name="challan_number"
                                    placeholder="Enter challan number">
                            </div>
                        </div>

                        <!-- Period Type and Dates -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="modal_period_type" class="form-label">Period Type</label>
                                <select class="form-select" id="modal_period_type" name="period_type">
                                    <option value="weekly" selected>Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="modal_period_start_date" class="form-label">Period Start Date</label>
                                <input type="date" class="form-control" id="modal_period_start_date"
                                    name="period_start_date" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="modal_period_end_date" class="form-label">Period End Date</label>
                                <input type="date" class="form-control" id="modal_period_end_date" name="period_end_date"
                                    value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="modal_subtotal" class="form-label">Amount <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="modal_subtotal" name="subtotal" min="0"
                                    step="0.01" placeholder="0.00" required oninput="calculateModalTotal()">
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="modal_vat_checkbox"
                                        name="vat_checkbox" onchange="toggleModalVATField()">
                                    <label class="form-check-label" for="modal_vat_checkbox">Add VAT</label>
                                </div>
                                <div id="modal_vat_field_container" style="display: none;">
                                    <label for="modal_vat_percentage" class="form-label">VAT Percentage</label>
                                    <input type="number" class="form-control" id="modal_vat_percentage"
                                        name="vat_percentage" value="0" min="0" max="100" step="0.01" placeholder="0.00"
                                        oninput="calculateModalTotal()">
                                    <input type="hidden" id="modal_tax" name="tax" value="0">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="modal_discount" class="form-label">Discount</label>
                                <input type="number" class="form-control" id="modal_discount" name="discount" value="0"
                                    min="0" step="0.01" placeholder="0.00" oninput="calculateModalTotal()">
                            </div>
                        </div>

                        <!-- Penalties Section -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Penalties</h6>
                                <button type="button" class="btn btn-sm btn-success" id="modal_addPenaltyBtn">
                                    <i class="bi bi-plus-circle me-1"></i>Add Penalty
                                </button>
                            </div>
                            <div id="modal_penaltiesContainer">
                                <!-- Penalties will be added here dynamically -->
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_status" class="form-label">Status <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="modal_status" name="status" required>
                                    <option value="sent" selected>Sent</option>
                                    <option value="draft">Draft</option>
                                    <option value="paid">Paid</option>
                                    <option value="overdue">Overdue</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="modal_due_date" class="form-label">Due Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="modal_due_date" name="due_date"
                                    value="{{ date('Y-m-d', strtotime('+7 days')) }}" min="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="modal_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="modal_notes" name="notes" rows="3"
                                placeholder="Additional notes..."></textarea>
                        </div>

                        <!-- Real-time Invoice Summary Table -->
                        <div class="card mt-4" id="modal_invoiceSummaryCard" style="display: none;">
                            <div class="card-header" style="background-color: var(--card-bg);">
                                <h6 class="mb-0">Invoice Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Description</th>
                                                <th class="text-end">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="modal_summaryTableBody">
                                            <!-- Summary rows will be added here -->
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Total Amount</th>
                                                <th class="text-end" id="modal_totalAmountDisplay">0.00</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Invoice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
        <!-- Select2 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
            rel="stylesheet" />
    @endpush

    @push('scripts')
        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            // Global filter variables for invoices
            var invoicesStatusFilter = '';
            var invoicesDateFilter = '';
            
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'invoicesTable') return true;
                
                var $row = $(settings.aoData[dataIndex].nTr);
                var status = $row.attr('data-status') || '';
                var invoiceDate = $row.attr('data-invoice-date') || '';
                
                // Status filter
                if (invoicesStatusFilter && status !== invoicesStatusFilter) return false;
                
                // Date filter
                if (invoicesDateFilter && invoiceDate) {
                    var rowDate = new Date(invoiceDate);
                    var today = new Date();
                    today.setHours(0, 0, 0, 0);
                    var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));
                    
                    if (invoicesDateFilter === 'today' && daysDiff !== 0) return false;
                    if (invoicesDateFilter === 'week' && daysDiff > 7) return false;
                    if (invoicesDateFilter === 'month' && daysDiff > 30) return false;
                    if (invoicesDateFilter === 'year' && daysDiff > 365) return false;
                }
                
                return true;
            });
            
            $(document).ready(function () {
                var table = $('#invoicesTable').DataTable({
                    pageLength: 15,
                    lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
                    order: [[3, 'desc']],
                    columnDefs: [
                        { orderable: false, targets: [7] },
                        { targets: '_all', className: 'text-nowrap' }
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search invoices...",
                        lengthMenu: "Show _MENU_",
                        emptyTable: "No invoices found.",
                        paginate: {
                            first: "<i class='bi bi-chevron-double-left'></i>",
                            last: "<i class='bi bi-chevron-double-right'></i>",
                            next: "<i class='bi bi-chevron-right'></i>",
                            previous: "<i class='bi bi-chevron-left'></i>"
                        }
                    }
                });
                
                // Filter event handlers
                $('#statusFilterInvoices').on('change', function() {
                    invoicesStatusFilter = $(this).val();
                    table.draw();
                });
                
                $('#dateFilterInvoices').on('change', function() {
                    invoicesDateFilter = $(this).val();
                    table.draw();
                });
                
                $('#clearFiltersInvoices').on('click', function() {
                    invoicesStatusFilter = '';
                    invoicesDateFilter = '';
                    $('#statusFilterInvoices').val('');
                    $('#dateFilterInvoices').val('');
                    table.draw();
                });

                // Initialize Select2 when modal is shown
                $('#createInvoiceModal').on('shown.bs.modal', function () {
                    if (!$('#modal_driver_id').hasClass('select2-hidden-accessible')) {
                        $('#modal_driver_id').select2({
                            theme: 'bootstrap-5',
                            placeholder: 'Search and select driver...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#createInvoiceModal')
                        });
                    }
                    if (!$('#modal_car_id').hasClass('select2-hidden-accessible')) {
                        $('#modal_car_id').select2({
                            theme: 'bootstrap-5',
                            placeholder: 'Search and select car...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#createInvoiceModal')
                        });
                    }
                });

                // Show/hide driver selection based on invoice type
                $('#modal_invoice_type').on('change', function () {
                    const driverRow = $('#modal_driverSelectionRow');
                    const driverSelect = $('#modal_driver_id');

                    if ($(this).val() === 'driver') {
                        driverRow.show();
                        driverSelect.prop('required', true);
                    } else {
                        driverRow.hide();
                        driverSelect.prop('required', false);
                        driverSelect.val(null).trigger('change');
                    }
                    if (typeof calculateModalTotal === 'function') {
                        calculateModalTotal();
                    }
                });

                // Reset modal when closed
                $('#createInvoiceModal').on('hidden.bs.modal', function () {
                    $('#quickInvoiceForm')[0].reset();
                    $('#modal_penaltiesContainer').empty();
                    $('#modal_invoiceSummaryCard').hide();
                    modalPenaltyIndex = 0;
                });

                // Handle invoice form submission
                $('#quickInvoiceForm').on('submit', function (e) {
                    const invoiceType = $('#modal_invoice_type').val();
                    const driverId = $('#modal_driver_id').val();

                    if (invoiceType === 'driver' && !driverId) {
                        e.preventDefault();
                        alert('Please select a driver');
                        $('#modal_driver_id').focus();
                        return false;
                    }

                    // Update form action with selected driver ID
                    const baseUrl = $(this).attr('action');
                    const finalDriverId = invoiceType === 'driver' && driverId ? driverId : 0;
                    const newUrl = baseUrl.replace('/0', '/' + finalDriverId);
                    $(this).attr('action', newUrl);
                });
            });

            // Modal-specific penalty index
            let modalPenaltyIndex = 0;

            // Add penalty field
            document.getElementById('modal_addPenaltyBtn').addEventListener('click', function () {
                addModalPenaltyField();
            });

            function addModalPenaltyField() {
                const container = document.getElementById('modal_penaltiesContainer');
                const penaltyDiv = document.createElement('div');
                penaltyDiv.className = 'row mb-2 penalty-row';
                penaltyDiv.dataset.index = modalPenaltyIndex;

                penaltyDiv.innerHTML = `
                <div class="col-md-5">
                    <input type="number" class="form-control penalty-amount" name="penalties[${modalPenaltyIndex}][amount]" min="0" step="0.01" placeholder="Amount" oninput="calculateModalTotal()" required>
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control penalty-reason" name="penalties[${modalPenaltyIndex}][reason]" placeholder="Reason" maxlength="500">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-danger remove-penalty" onclick="removeModalPenalty(${modalPenaltyIndex})">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </div>
            `;

                container.appendChild(penaltyDiv);
                modalPenaltyIndex++;
                calculateModalTotal();
            }

            function removeModalPenalty(index) {
                const row = document.querySelector(`#modal_penaltiesContainer .penalty-row[data-index="${index}"]`);
                if (row) {
                    row.remove();
                    calculateModalTotal();
                }
            }

            function toggleModalVATField() {
                const checkbox = document.getElementById('modal_vat_checkbox');
                const container = document.getElementById('modal_vat_field_container');
                const vatPercentage = document.getElementById('modal_vat_percentage');

                if (checkbox.checked) {
                    container.style.display = 'block';
                    vatPercentage.value = vatPercentage.value || '0';
                } else {
                    container.style.display = 'none';
                    vatPercentage.value = '0';
                }
                calculateModalTotal();
            }

            function calculateModalTotal() {
                const subtotal = parseFloat(document.getElementById('modal_subtotal').value) || 0;
                const discount = parseFloat(document.getElementById('modal_discount').value) || 0;

                // Calculate VAT as percentage of amount
                let tax = 0;
                const vatCheckbox = document.getElementById('modal_vat_checkbox');
                if (vatCheckbox.checked) {
                    const vatPercentage = parseFloat(document.getElementById('modal_vat_percentage').value) || 0;
                    tax = (subtotal * vatPercentage) / 100;
                    document.getElementById('modal_tax').value = tax.toFixed(2);
                } else {
                    document.getElementById('modal_tax').value = '0';
                }

                // Calculate total penalties
                let totalPenalties = 0;
                document.querySelectorAll('#modal_penaltiesContainer .penalty-amount').forEach(input => {
                    const amount = parseFloat(input.value) || 0;
                    totalPenalties += amount;
                });

                const totalAmount = subtotal + tax + totalPenalties - discount;

                // Update display
                document.getElementById('modal_totalAmountDisplay').textContent = totalAmount.toFixed(2);

                // Update summary table
                updateModalSummaryTable(subtotal, tax, totalPenalties, discount, totalAmount);
            }

            function updateModalSummaryTable(subtotal, tax, penalties, discount, total) {
                const tbody = document.getElementById('modal_summaryTableBody');
                const card = document.getElementById('modal_invoiceSummaryCard');

                tbody.innerHTML = '';

                if (subtotal > 0) {
                    tbody.innerHTML += `<tr><td>Amount</td><td class="text-end">${subtotal.toFixed(2)}</td></tr>`;
                }
                if (tax > 0) {
                    tbody.innerHTML += `<tr><td>VAT</td><td class="text-end">${tax.toFixed(2)}</td></tr>`;
                }
                if (penalties > 0) {
                    tbody.innerHTML += `<tr><td>Penalties</td><td class="text-end">${penalties.toFixed(2)}</td></tr>`;
                }
                if (discount > 0) {
                    tbody.innerHTML += `<tr><td>Discount</td><td class="text-end text-danger">-${discount.toFixed(2)}</td></tr>`;
                }

                if (tbody.innerHTML.trim() !== '') {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        </script>
                <script>
                    $(document).ready(function () {
                        function updateInvoiceStatus(driverId, invoiceId, status) {
                            var url = '/admin/drivers/' + driverId + '/invoices/' + invoiceId + '/update-status';

                            return $.ajax({
                                url: url,
                                method: 'PATCH',
                                contentType: 'application/json',
                                data: JSON.stringify({ status: status }),
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });
                        }

                        $(document).on('change', '.invoice-status-dropdown', function () {
                            var $sel = $(this);
                            var invoiceId = $sel.data('invoice-id');
                            var driverId = $sel.data('driver-id');
                            var status = $sel.val();

                            updateInvoiceStatus(driverId, invoiceId, status)
                                .done(function () {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Updated',
                                        text: 'Invoice status updated successfully!',
                                        timer: 1500,
                                        didClose: function() {
                                            location.reload();
                                        }
                                    });
                                })
                                .fail(function () {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Failed',
                                        text: 'Failed to update invoice status.'
                                    });
                                });
                        });
                    });
                </script>
    @endpush
@endsection