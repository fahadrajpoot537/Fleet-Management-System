@extends('layouts.app')

@section('title', 'Edit Car Expense')
@section('page-title', 'Edit Expense - ' . $car->make_model)

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Cars</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $car->id) : (auth()->user()->isManager() ? route('manager.cars.show', $car->id) : route('employee.cars.show', $car->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">{{ $car->make_model }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.index', $car->id) : (auth()->user()->isManager() ? route('manager.cars.expenses.index', $car->id) : route('employee.cars.expenses.index', $car->id)) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Expenses</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Expense</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Expense for {{ $car->make_model }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.update', [$car->id, $expense->id]) : (auth()->user()->isManager() ? route('manager.cars.expenses.update', [$car->id, $expense->id]) : route('employee.cars.expenses.update', [$car->id, $expense->id])) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expense_type" class="form-label">Expense Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('expense_type') is-invalid @enderror" id="expense_type" name="expense_type" required>
                                    <option value="">Select Type</option>
                                    <option value="repair" {{ old('expense_type', $expense->expense_type) == 'repair' ? 'selected' : '' }}>Repair</option>
                                    <option value="tax" {{ old('expense_type', $expense->expense_type) == 'tax' ? 'selected' : '' }}>Tax</option>
                                </select>
                                @error('expense_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="expense_date" class="form-label">Expense Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('expense_date') is-invalid @enderror" id="expense_date" name="expense_date" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" required>
                                @error('expense_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" min="0" step="0.01" placeholder="0.00" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description', $expense->description) }}" placeholder="Brief description of expense">
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Additional notes...">{{ old('notes', $expense->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Expense</button>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.index', $car->id) : (auth()->user()->isManager() ? route('manager.cars.expenses.index', $car->id) : route('employee.cars.expenses.index', $car->id)) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

