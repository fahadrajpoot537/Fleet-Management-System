@extends('layouts.app')

@section('title', 'Car Expenses')
@section('page-title', 'Car Expenses - ' . $car->make_model)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Cars</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $car->id) : (auth()->user()->isManager() ? route('manager.cars.show', $car->id) : route('employee.cars.show', $car->id)) }}"
            style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $car->make_model }}</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Expenses</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center"
                style="background-color: var(--card-bg);">
                <h5 class="mb-0">Expenses for {{ $car->make_model }} ({{ $car->registration_number }})</h5>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.create', $car->id) : (auth()->user()->isManager() ? route('manager.cars.expenses.create', $car->id) : route('employee.cars.expenses.create', $car->id)) }}"
                    class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-2"></i>Add Expense
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Total Repair Expenses</h6>
                                <h3 class="mb-0 text-danger">£{{ number_format($car->getTotalRepairExpenses(), 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Total Tax Expenses</h6>
                                <h3 class="mb-0 text-danger">£{{ number_format($car->getTotalTaxExpenses(), 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Total Expenses</h6>
                                <h3 class="mb-0 text-danger">£{{ number_format($car->getTotalExpenses(), 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="expensesTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenses as $expense)
                                <tr data-expense-type="{{ $expense->expense_type }}">
                                    <td>{{ $expense->expense_date->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $expense->expense_type == 'repair' ? 'warning' : 'info' }}">
                                            {{ ucfirst($expense->expense_type) }}
                                        </span>
                                    </td>
                                    <td class="text-end">£{{ number_format($expense->amount, 2) }}</td>
                                    <td>{{ $expense->description ?? 'N/A' }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.edit', [$car->id, $expense->id]) : (auth()->user()->isManager() ? route('manager.cars.expenses.edit', [$car->id, $expense->id]) : route('employee.cars.expenses.edit', [$car->id, $expense->id])) }}"
                                                class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form
                                                action="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.destroy', [$car->id, $expense->id]) : (auth()->user()->isManager() ? route('manager.cars.expenses.destroy', [$car->id, $expense->id]) : route('employee.cars.expenses.destroy', [$car->id, $expense->id])) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this expense?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No expenses found. <a
                                            href="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.create', $car->id) : (auth()->user()->isManager() ? route('manager.cars.expenses.create', $car->id) : route('employee.cars.expenses.create', $car->id)) }}">Add
                                            your first expense</a></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($expenses->hasPages())
                    <div class="mt-3">
                        {{ $expenses->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                // Custom filter function for expense type
                var typeFilter = '';

                $.fn.dataTable.ext.search.push(
                    function (settings, data, dataIndex) {
                        if (settings.nTable.id !== 'expensesTable') {
                            return true;
                        }

                        if (typeFilter === '' || typeFilter === 'all') {
                            return true;
                        }

                        var row = $('#expensesTable').DataTable().row(dataIndex).node();
                        var type = $(row).data('expense-type');
                        return type === typeFilter;
                    }
                );

                // Initialize DataTable
                var table = $('#expensesTable').DataTable({
                    pageLength: 15,
                    lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "All"]],
                    order: [[0, 'desc']], // Sort by Date
                    columnDefs: [
                        { orderable: false, targets: [4] }, // Disable sorting on Actions
                        { targets: '_all', className: 'text-nowrap' } // Single line for all columns
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search expenses...",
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
                        emptyTable: "No expenses found."
                    },
                    dom: '<"row mb-3"<"col-sm-12 col-md-6"<"d-flex align-items-center flex-wrap"<l><"#filterDropdownContainer">>><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    initComplete: function () {
                        // Add filter dropdown
                        var filterContainer = $('#filterDropdownContainer');
                        filterContainer.html(
                            '<select class="table-filter-dropdown" id="typeFilter">' +
                            '<option value="all">All Types</option>' +
                            '<option value="repair">Repair</option>' +
                            '<option value="tax">Tax</option>' +
                            '<option value="other">Other</option>' +
                            '</select>'
                        );

                        $('#typeFilter').on('change', function () {
                            typeFilter = $(this).val();
                            table.draw();
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection