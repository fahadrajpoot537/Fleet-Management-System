@extends('layouts.app')

@section('title', 'Driver Receipts')
@section('page-title', 'Receipts - ' . $driver->name)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.show', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id)) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $driver->name }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Receipts</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center"
                style="background-color: var(--card-bg);">
                <h5 class="mb-0">Receipts - {{ $driver->name }}</h5>
                <div>
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.create', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.create', $driver->id) : route('employee.drivers.payments.create', $driver->id)) }}"
                        class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-2"></i>Create Receipt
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

                @if($payments->count() > 0)
                    <!-- Filter Section -->
                    <div class="row mb-3" id="paymentsFilterSection">
                        <div class="col-12">
                            <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded" style="background-color: var(--sidebar-hover);">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                                    <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                                </div>
                                <select class="form-select form-select-sm" id="statusFilterPayments" style="width: auto; min-width: 130px;">
                                    <option value="">All Status</option>
                                    <option value="paid">Paid</option>
                                    <option value="pending">Pending</option>
                                    <option value="overdue">Overdue</option>
                                    <option value="right_off">Right-Off</option>
                                </select>
                                <select class="form-select form-select-sm" id="typeFilterPayments" style="width: auto; min-width: 130px;">
                                    <option value="">All Types</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                                <select class="form-select form-select-sm" id="dateFilterPayments" style="width: auto; min-width: 130px;">
                                    <option value="">All Dates</option>
                                    <option value="today">Today</option>
                                    <option value="week">Last 7 Days</option>
                                    <option value="month">Last 30 Days</option>
                                    <option value="year">Last Year</option>
                                </select>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersPayments">
                                    <i class="bi bi-x-circle me-1"></i>Clear
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="paymentsTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Receipt #</th>
                                    <th>Type</th>
                                    <th>Receipt Date</th>
                                    <th>Due Date</th>
                                    <th>Base Amount</th>
                                    <th>Fine</th>
                                    <th>Right-Off</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                    <tr data-status="{{ strtolower($payment->status) }}"
                                        data-payment-type="{{ strtolower($payment->payment_type ?? '') }}"
                                        data-payment-date="{{ $payment->payment_date->format('Y-m-d') }}">
                                        <td>{{ $payment->payment_number }}</td>
                                        <td><span class="badge bg-info">{{ ucfirst($payment->payment_type) }}</span></td>
                                        <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                        <td>{{ $payment->due_date->format('M d, Y') }}</td>
                                        <td>£ {{ number_format($payment->base_amount, 2) }}</td>
                                        <td>£ {{ number_format($payment->fine_amount, 2) }}</td>
                                        <td>£ {{ number_format($payment->right_off_amount, 2) }}</td>
                                        <td><strong>£ {{ number_format($payment->total_amount, 2) }}</strong></td>
                                        <td>
                                            <select class="payment-status-dropdown form-select form-select-sm" data-driver-id="{{ $driver->id }}" data-payment-id="{{ $payment->id }}" style="min-width: 160px;">
                                                <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                                <option value="overdue" {{ $payment->status == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                                <option value="right_off" {{ $payment->status == 'right_off' ? 'selected' : '' }}>Right-Off</option>
                                            </select>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.show', [$driver->id, $payment->id]) : (auth()->user()->isManager() ? route('manager.drivers.payments.show', [$driver->id, $payment->id]) : route('employee.drivers.payments.show', [$driver->id, $payment->id])) }}"
                                                    class="btn btn-outline-primary" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.edit', [$driver->id, $payment->id]) : (auth()->user()->isManager() ? route('manager.drivers.payments.edit', [$driver->id, $payment->id]) : route('employee.drivers.payments.edit', [$driver->id, $payment->id])) }}"
                                                    class="btn btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form
                                                    action="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.destroy', [$driver->id, $payment->id]) : (auth()->user()->isManager() ? route('manager.drivers.payments.destroy', [$driver->id, $payment->id]) : route('employee.drivers.payments.destroy', [$driver->id, $payment->id])) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this receipt?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Laravel Pagination Links --}}
                    @if(method_exists($payments, 'links'))
                    <div class="d-flex justify-content-center mt-4">
                        {{ $payments->links() }}
                    </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-3">No receipts found.</p>
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.create', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.create', $driver->id) : route('employee.drivers.payments.create', $driver->id)) }}"
                            class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Create First Receipt
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Global filter variables for payments
            var paymentsStatusFilter = '';
            var paymentsTypeFilter = '';
            var paymentsDateFilter = '';

            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'paymentsTable') return true;
                
                var $row = $(settings.aoData[dataIndex].nTr);
                var status = $row.attr('data-status') || '';
                var paymentType = $row.attr('data-payment-type') || '';
                var paymentDate = $row.attr('data-payment-date') || '';

                // Status filter
                if (paymentsStatusFilter && status !== paymentsStatusFilter) return false;

                // Payment type filter
                if (paymentsTypeFilter && paymentType !== paymentsTypeFilter) return false;

                // Date filter
                if (paymentsDateFilter && paymentDate) {
                    var rowDate = new Date(paymentDate);
                    var today = new Date();
                    today.setHours(0, 0, 0, 0);
                    var daysDiff = Math.floor((today - rowDate) / (1000 * 60 * 60 * 24));

                    if (paymentsDateFilter === 'today' && daysDiff !== 0) return false;
                    if (paymentsDateFilter === 'week' && daysDiff > 7) return false;
                    if (paymentsDateFilter === 'month' && daysDiff > 30) return false;
                    if (paymentsDateFilter === 'year' && daysDiff > 365) return false;
                }

                return true;
            });

            $(document).ready(function () {
                var table = $('#paymentsTable').DataTable({
                    pageLength: 15,
                    lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
                    order: [[2, 'desc']],
                    columnDefs: [
                        { orderable: false, targets: [9] },
                        { targets: '_all', className: 'text-nowrap' }
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search receipts...",
                        lengthMenu: "Show _MENU_",
                        emptyTable: "No receipts found.",
                        paginate: {
                            first: "<i class='bi bi-chevron-double-left'></i>",
                            last: "<i class='bi bi-chevron-double-right'></i>",
                            next: "<i class='bi bi-chevron-right'></i>",
                            previous: "<i class='bi bi-chevron-left'></i>"
                        }
                    }
                });

                // Filter event handlers
                $('#statusFilterPayments').on('change', function() {
                    paymentsStatusFilter = $(this).val();
                    table.draw();
                });

                $('#typeFilterPayments').on('change', function() {
                    paymentsTypeFilter = $(this).val();
                    table.draw();
                });

                $('#dateFilterPayments').on('change', function() {
                    paymentsDateFilter = $(this).val();
                    table.draw();
                });

                $('#clearFiltersPayments').on('click', function() {
                    paymentsStatusFilter = '';
                    paymentsTypeFilter = '';
                    paymentsDateFilter = '';
                    $('#statusFilterPayments').val('');
                    $('#typeFilterPayments').val('');
                    $('#dateFilterPayments').val('');
                    table.draw();
                });
            });
        </script>
                <script>
                    $(document).ready(function () {
                        function updatePaymentStatus(driverId, paymentId, status, reason) {
                            var url = '/admin/drivers/' + driverId + '/payments/' + paymentId + '/update-status';

                            return $.ajax({
                                url: url,
                                method: 'PATCH',
                                contentType: 'application/json',
                                data: JSON.stringify({ status: status, status_reason: reason }),
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });
                        }

                        var pendingUpdate = null;

                        $(document).on('change', '.payment-status-dropdown', function () {
                            var $sel = $(this);
                            var driverId = $sel.data('driver-id');
                            var paymentId = $sel.data('payment-id');
                            var status = $sel.val();

                            // If marking as right_off, ask for a reason
                            if (status === 'right_off') {
                                $('#paymentStatusReasonModal').data('driver-id', driverId).data('payment-id', paymentId).modal('show');
                                return;
                            }

                            // Immediate update for other statuses
                            updatePaymentStatus(driverId, paymentId, status, '')
                                .done(function (res) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Updated',
                                        text: 'Payment status updated successfully!',
                                        timer: 1500,
                                        didClose: function() {
                                            location.reload();
                                        }
                                    });
                                })
                                .fail(function (xhr) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Failed',
                                        text: 'Failed to update status.'
                                    });
                                });
                        });

                        $('#savePaymentStatusReason').on('click', function () {
                            var reason = $('#paymentStatusReason').val().trim();
                            var driverId = $('#paymentStatusReasonModal').data('driver-id');
                            var paymentId = $('#paymentStatusReasonModal').data('payment-id');
                            if (!reason) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Missing Reason',
                                    text: 'Please provide a reason.'
                                });
                                return;
                            }

                            updatePaymentStatus(driverId, paymentId, 'right_off', reason)
                                .done(function (res) {
                                    $('#paymentStatusReasonModal').modal('hide');
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Updated',
                                        text: 'Payment marked as right-off successfully!',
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
                                        text: 'Failed to save reason.'
                                    });
                                });
                        });
                    });
                </script>

                <!-- Modal: Payment Status Reason -->
                <div class="modal fade" id="paymentStatusReasonModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Reason for Right-Off</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="paymentStatusReason" class="form-label">Reason</label>
                                    <textarea id="paymentStatusReason" class="form-control" rows="4" maxlength="1000" placeholder="Describe why this receipt is being written off"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" id="savePaymentStatusReason" class="btn btn-primary">Save Reason</button>
                            </div>
                        </div>
                    </div>
                </div>
    @endpush
@endsection