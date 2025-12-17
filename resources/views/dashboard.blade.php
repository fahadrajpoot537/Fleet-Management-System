@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Main Quick Actions -->
    <div class="row g-1 mb-2">
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.create') : (auth()->user()->isManager() ? route('manager.cars.create') : route('employee.cars.create')) }}" class="btn btn-outline-secondary btn-sm w-100 py-1 text-decoration-none">
                <i class="bi bi-plus-circle me-1"></i>Add Car
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.create') : (auth()->user()->isManager() ? route('manager.drivers.create') : route('employee.drivers.create')) }}" class="btn btn-outline-secondary btn-sm w-100 py-1 text-decoration-none">
                <i class="bi bi-person-plus me-1"></i>Add Driver
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create') : (auth()->user()->isManager() ? route('manager.bookings.create') : route('employee.bookings.create')) }}" class="btn btn-outline-secondary btn-sm w-100 py-1 text-decoration-none">
                <i class="bi bi-calendar-plus me-1"></i>Create Booking
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.ledger.consolidated') : (auth()->user()->isManager() ? route('manager.ledger.consolidated') : route('employee.ledger.consolidated')) }}" class="btn btn-outline-secondary btn-sm w-100 py-1 text-decoration-none">
                <i class="bi bi-journal-text me-1"></i>View Ledger
            </a>
        </div>
    </div>

    <!-- Create Invoice & Expense Quick Actions -->
    <div class="row g-1 mb-2">
        <div class="col-md-6 col-sm-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100 py-1" data-bs-toggle="modal" data-bs-target="#createInvoiceModal">
                <i class="bi bi-file-earmark-plus me-1"></i>Create Invoice
            </button>
        </div>
        <div class="col-md-6 col-sm-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100 py-1" data-bs-toggle="modal" data-bs-target="#createExpenseModal">
                <i class="bi bi-cash-stack me-1"></i>Add Expense
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border-0 shadow-sm stat-card h-100" style="cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small text-muted">Total Cars</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalCars ?? 0) }}</h3>
                            </div>
                            <i class="bi bi-car-front fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border-0 shadow-sm stat-card h-100" style="cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small text-muted">Total Drivers</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalDrivers ?? 0) }}</h3>
                            </div>
                            <i class="bi bi-person-badge fs-1 text-info"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border-0 shadow-sm stat-card h-100" style="cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small text-muted">Active Bookings</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($activeBookings ?? 0) }}</h3>
                            </div>
                            <i class="bi bi-calendar-check fs-1 text-warning"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index', ['status' => 'pending']) : (auth()->user()->isManager() ? route('manager.invoices.index', ['status' => 'pending']) : route('employee.invoices.index', ['status' => 'pending'])) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border-0 shadow-sm stat-card h-100" style="cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small text-muted">Pending Invoices</p>
                                <h3 class="mb-0 fw-bold">£ {{ number_format($pendingInvoicesAmount ?? 0, 0) }}</h3>
                                <small class="text-muted">({{ $pendingInvoicesCount ?? 0 }} invoices)</small>
                        </div>
                            <i class="bi bi-exclamation-circle fs-1 text-danger"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Financial Statistics - Profit/Loss Overview -->
    <div class="row g-1 mb-2">
        <div class="col-12">
            <div class="card border {{ ($netProfitLoss ?? 0) >= 0 ? 'border-success' : 'border-danger' }}">
                <div class="card-header p-2 {{ ($netProfitLoss ?? 0) >= 0 ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' }}">
                    <h6 class="mb-0">
                        <i class="bi bi-graph-up me-1"></i>
                        Profit & Loss Overview
                        <span class="badge {{ ($netProfitLoss ?? 0) >= 0 ? 'bg-success' : 'bg-danger' }} ms-2">
                            Net: {{ ($netProfitLoss ?? 0) >= 0 ? '+' : '' }}£{{ number_format($netProfitLoss ?? 0, 0) }}
                        </span>
                    </h6>
                </div>
                <div class="card-body p-2">
                    <div class="row g-2">
                        <!-- Paid Income -->
                        <div class="col-md-3 col-sm-6">
                            <div class="card border-success h-100">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="mb-0" style="font-size: 0.7rem; color: #6c757d;">Paid Income</p>
                                            <h6 class="mb-0 fw-bold text-success">£{{ number_format($totalPaidIncome ?? 0, 0) }}</h6>
                                            <small class="text-muted" style="font-size: 0.65rem;">Only paid amounts</small>
                                        </div>
                                        <i class="bi bi-cash-coin text-success" style="font-size: 1.5rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Total Expenses -->
                        <div class="col-md-3 col-sm-6">
                            <div class="card border-danger h-100">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="mb-0" style="font-size: 0.7rem; color: #6c757d;">Total Expenses</p>
                                            <h6 class="mb-0 fw-bold text-danger">£{{ number_format($totalExpenses ?? 0, 0) }}</h6>
                                            <small class="text-muted" style="font-size: 0.65rem;">All car expenses</small>
                                        </div>
                                        <i class="bi bi-credit-card text-danger" style="font-size: 1.5rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Unpaid Amount -->
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index', ['status' => 'pending']) : (auth()->user()->isManager() ? route('manager.invoices.index', ['status' => 'pending']) : route('employee.invoices.index', ['status' => 'pending'])) }}" class="text-decoration-none" style="color: inherit;">
                                <div class="card border-warning h-100">
                                    <div class="card-body p-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-0" style="font-size: 0.7rem; color: #6c757d;">Unpaid Amount</p>
                                                <h6 class="mb-0 fw-bold text-warning">£{{ number_format($totalUnpaidAmount ?? 0, 0) }}</h6>
                                                <small class="text-danger" style="font-size: 0.65rem;">Not in profit yet</small>
                                            </div>
                                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 1.5rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- Net Profit/Loss -->
                        <div class="col-md-3 col-sm-6">
                            <div class="card {{ ($netProfitLoss ?? 0) >= 0 ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' }} h-100">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="mb-0" style="font-size: 0.7rem; color: #6c757d;">Net {{ ($netProfitLoss ?? 0) >= 0 ? 'Profit' : 'Loss' }}</p>
                                            <h6 class="mb-0 fw-bold {{ ($netProfitLoss ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ ($netProfitLoss ?? 0) >= 0 ? '+' : '-' }}£{{ number_format(abs($netProfitLoss ?? 0), 0) }}
                                            </h6>
                                            <small class="text-muted" style="font-size: 0.65rem;">Income - Expenses</small>
                                        </div>
                                        <i class="bi {{ ($netProfitLoss ?? 0) >= 0 ? 'bi-graph-up-arrow text-success' : 'bi-graph-down-arrow text-danger' }}" style="font-size: 1.5rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cars Profit/Loss Summary -->
    <div class="row g-1 mb-2">
        <div class="col-md-3 col-sm-6">
            <div class="card border h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Cars in Profit</p>
                            <h6 class="mb-0 fw-bold text-success">{{ $carsInProfit ?? 0 }}</h6>
                        </div>
                        <i class="bi bi-car-front text-success" style="font-size: 1.2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Cars in Loss</p>
                            <h6 class="mb-0 fw-bold text-danger">{{ $carsInLoss ?? 0 }}</h6>
                        </div>
                        <i class="bi bi-car-front text-danger" style="font-size: 1.2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index', ['status' => 'paid']) : (auth()->user()->isManager() ? route('manager.invoices.index', ['status' => 'paid']) : route('employee.invoices.index', ['status' => 'paid'])) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border h-100">
                    <div class="card-body p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Paid Invoices</p>
                                <h6 class="mb-0 fw-bold text-info">£{{ number_format($paidInvoices ?? 0, 0) }}</h6>
                            </div>
                            <i class="bi bi-check-circle text-info" style="font-size: 1.2rem;"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Security Deposits</p>
                            <h6 class="mb-0 fw-bold text-primary">£{{ number_format($totalSecurityDeposits ?? 0, 0) }}</h6>
                        </div>
                        <i class="bi bi-shield-check text-primary" style="font-size: 1.2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Car Status Quick View -->
    <div class="row g-1 mb-2">
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['status' => 'available']) : (auth()->user()->isManager() ? route('manager.cars.index', ['status' => 'available']) : route('employee.cars.index', ['status' => 'available'])) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border h-100" style="border-left: 2px solid #28a745 !important;">
                    <div class="card-body p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Available</p>
                                <h6 class="mb-0 fw-bold text-success">{{ number_format($availableCars ?? 0) }}</h6>
                            </div>
                            <i class="bi bi-check-circle text-success" style="font-size: 1.2rem;"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['status' => 'rented']) : (auth()->user()->isManager() ? route('manager.cars.index', ['status' => 'rented']) : route('employee.cars.index', ['status' => 'rented'])) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border h-100" style="border-left: 2px solid #ffc107 !important;">
                    <div class="card-body p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Rented</p>
                                <h6 class="mb-0 fw-bold text-warning">{{ number_format($rentedCars ?? 0) }}</h6>
                            </div>
                            <i class="bi bi-car-front text-warning" style="font-size: 1.2rem;"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['status' => 'repair']) : (auth()->user()->isManager() ? route('manager.cars.index', ['status' => 'repair']) : route('employee.cars.index', ['status' => 'repair'])) }}" class="text-decoration-none" style="color: inherit;">
                <div class="card border h-100" style="border-left: 2px solid #dc3545 !important;">
                    <div class="card-body p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Repair</p>
                                <h6 class="mb-0 fw-bold text-danger">{{ number_format($repairCars ?? 0) }}</h6>
                            </div>
                            <i class="bi bi-tools text-danger" style="font-size: 1.2rem;"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Expiring Documents Section -->
    <div class="row g-1 mb-2">
        <div class="col-12">
            <div class="card border">
                <div class="card-header border-bottom p-2" style="background-color: var(--card-bg);">
                    <h6 class="mb-0"><i class="bi bi-calendar-exclamation me-1"></i>Expiring Documents (Next 1 Month)</h6>
                </div>
                <div class="card-body p-2">
                    <div class="row g-1">
                        <div class="col-md-4 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['expiry_type' => 'mot']) : (auth()->user()->isManager() ? route('manager.cars.index', ['expiry_type' => 'mot']) : route('employee.cars.index', ['expiry_type' => 'mot'])) }}" class="text-decoration-none" style="color: inherit;">
                                <div class="card border h-100" style="border-left: 2px solid #ff9800 !important;">
                                    <div class="card-body p-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">MOT Expiring</p>
                                                <h6 class="mb-0 fw-bold text-warning">{{ number_format($motExpiringCars ?? 0) }}</h6>
                                            </div>
                                            <i class="bi bi-calendar-x text-warning" style="font-size: 1.2rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['expiry_type' => 'phv']) : (auth()->user()->isManager() ? route('manager.cars.index', ['expiry_type' => 'phv']) : route('employee.cars.index', ['expiry_type' => 'phv'])) }}" class="text-decoration-none" style="color: inherit;">
                                <div class="card border h-100" style="border-left: 2px solid #9c27b0 !important;">
                                    <div class="card-body p-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">PHV Expiring</p>
                                                <h6 class="mb-0 fw-bold text-purple">{{ number_format($phvExpiringCars ?? 0) }}</h6>
                                            </div>
                                            <i class="bi bi-calendar-x text-purple" style="font-size: 1.2rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['expiry_type' => 'road_tax']) : (auth()->user()->isManager() ? route('manager.cars.index', ['expiry_type' => 'road_tax']) : route('employee.cars.index', ['expiry_type' => 'road_tax'])) }}" class="text-decoration-none" style="color: inherit;">
                                <div class="card border h-100" style="border-left: 2px solid #f44336 !important;">
                                    <div class="card-body p-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">Road Tax Expiring</p>
                                                <h6 class="mb-0 fw-bold text-danger">{{ number_format($roadTaxExpiringCars ?? 0) }}</h6>
                                            </div>
                                            <i class="bi bi-calendar-x text-danger" style="font-size: 1.2rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Per-Car Profit/Loss Section -->
    @if(!empty($carProfitLoss) && count($carProfitLoss) > 0)
        <div class="row g-1 mb-2">
            <div class="col-12">
                <div class="card border">
                    <div class="card-header border-bottom p-2" style="background-color: var(--card-bg);">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="bi bi-car-front me-1"></i>Per-Car Profit/Loss Analysis</h6>
                            <small class="text-muted">Sorted by profit (highest first)</small>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0" style="font-size: 0.85rem;">
                                <thead>
                                    <tr>
                                        <th>Car</th>
                                        <th class="text-end">Paid Income</th>
                                        <th class="text-end">Expenses</th>
                                        <th class="text-end">Unpaid</th>
                                        <th class="text-end">Profit/Loss</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($carProfitLoss, 0, 10) as $carData)
                                        <tr>
                                            <td>
                                                <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $carData['car']->id) : (auth()->user()->isManager() ? route('manager.cars.show', $carData['car']->id) : route('employee.cars.show', $carData['car']->id)) }}" class="text-decoration-none">
                                                    <strong>{{ $carData['car']->make_model }}</strong>
                                                    <br><small class="text-muted">{{ $carData['car']->registration_number }}</small>
                                                </a>
                                            </td>
                                            <td class="text-end text-success">£{{ number_format($carData['revenue'], 0) }}</td>
                                            <td class="text-end text-danger">£{{ number_format($carData['expenses'], 0) }}</td>
                                            <td class="text-end text-warning">
                                                @if(($carData['unpaid'] ?? 0) > 0)
                                                    £{{ number_format($carData['unpaid'], 0) }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end fw-bold {{ $carData['profit_loss'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ $carData['profit_loss'] >= 0 ? '+' : '' }}£{{ number_format($carData['profit_loss'], 0) }}
                                            </td>
                                            <td class="text-center">
                                                @if($carData['profit_loss'] >= 0)
                                                    <span class="badge bg-success"><i class="bi bi-arrow-up"></i> Profit</span>
                                                @else
                                                    <span class="badge bg-danger"><i class="bi bi-arrow-down"></i> Loss</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                @if(count($carProfitLoss) > 10)
                                    <tfoot>
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                <small class="text-muted">Showing top 10 cars. View all cars for complete analysis.</small>
                                            </td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Cars in Repair Section -->
    @if($repairCarsWithDescriptions->count() > 0)
        <div class="row g-1 mb-2">
            <div class="col-12">
                <div class="card border border-danger">
                    <div class="card-header border-bottom border-danger p-2" style="background-color: rgba(220, 53, 69, 0.1);">
                        <h6 class="mb-0 text-danger"><i class="bi bi-tools me-1"></i>Cars in Repair ({{ $repairCarsWithDescriptions->count() }})</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="row g-2">
                            @foreach($repairCarsWithDescriptions as $car)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card border border-danger h-100">
                                        <div class="row g-0 h-100">
                                            <div class="col-md-4">
                                                @if($car->images->count() > 0)
                                                    <img src="{{ asset('storage/' . $car->images->first()->image_path) }}"
                                                        alt="{{ $car->make_model }}" class="rounded-start"
                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary d-flex align-items-center justify-content-center h-100 rounded-start">
                                                        <i class="bi bi-car-front text-white" style="font-size: 1.5rem;"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-8">
                                                <div class="card-body p-2">
                                                    <h6 class="card-title mb-1">{{ $car->make_model }}</h6>
                                                    <p class="card-text mb-1">
                                                        <small class="text-muted">{{ $car->registration_number }}</small>
                                                    </p>
                                                    @if($car->status_reason)
                                                        <div class="alert alert-light border border-danger p-2 mb-2" style="font-size: 0.85rem;">
                                                            <i class="bi bi-exclamation-circle text-danger me-1"></i>
                                                            <strong>Repair Reason:</strong><br>
                                                            {{ Str::limit($car->status_reason, 120) }}
                                                        </div>
                                                    @else
                                                        <small class="text-muted">No repair reason specified.</small>
                                                    @endif
                                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $car->id) : (auth()->user()->isManager() ? route('manager.cars.show', $car->id) : route('employee.cars.show', $car->id)) }}"
                                                        class="btn btn-sm btn-outline-danger mt-1">
                                                        <i class="bi bi-eye me-1"></i>View
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Quick Access Grid -->
    <div class="row g-1 mb-2">
        <div class="col-12">
            <div class="card border">
                <div class="card-header border-bottom p-2" style="background-color: var(--card-bg);">
                    <h6 class="mb-0"><i class="bi bi-grid-3x3-gap me-1"></i>Quick Access</h6>
                </div>
                <div class="card-body p-2">
                    <div class="row g-1">
                        <!-- Cars Section -->
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" class="btn btn-outline-primary btn-sm w-100 py-1 text-decoration-none">
                                <i class="bi bi-car-front me-1"></i>All Cars
                            </a>
                        </div>
                        <!-- Drivers Section -->
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" class="btn btn-outline-info btn-sm w-100 py-1 text-decoration-none">
                                <i class="bi bi-people me-1"></i>All Drivers
                            </a>
                        </div>
                        <!-- Bookings Section -->
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}" class="btn btn-outline-warning btn-sm w-100 py-1 text-decoration-none">
                                <i class="bi bi-calendar-check me-1"></i>All Bookings
                            </a>
                        </div>
                        <!-- Invoices Section -->
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index') : (auth()->user()->isManager() ? route('manager.invoices.index') : route('employee.invoices.index')) }}" class="btn btn-outline-danger btn-sm w-100 py-1 text-decoration-none">
                                <i class="bi bi-file-earmark-text me-1"></i>All Invoices
                            </a>
                        </div>
                        <!-- Payments Section -->
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" class="btn btn-outline-secondary btn-sm w-100 py-1 text-decoration-none">
                                <i class="bi bi-credit-card me-1"></i>All Payments
                            </a>
                        </div>
                        <!-- Users Section -->
                        @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.users.index') : route('manager.users.index') }}" class="btn btn-outline-dark btn-sm w-100 py-1 text-decoration-none">
                                <i class="bi bi-person-badge me-1"></i>All Users
                            </a>
                        </div>
                        @endif
                        <!-- Settings Section -->
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.settings.index') : (auth()->user()->isManager() ? route('manager.settings.index') : route('employee.settings.index')) }}" class="btn btn-outline-primary btn-sm w-100 py-1 text-decoration-none">
                                <i class="bi bi-gear me-1"></i>Settings
                            </a>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Create Invoice Modal -->
<div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-labelledby="createInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createInvoiceModalLabel"><i class="bi bi-file-earmark-plus me-2"></i>Create Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.store', 0) : (auth()->user()->isManager() ? route('manager.drivers.invoices.store', 0) : route('employee.drivers.invoices.store', 0)) }}" method="POST" id="quickInvoiceForm">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="modal_invoice_type" class="form-label">Bill To <span class="text-danger">*</span></label>
                            <select class="form-select" id="modal_invoice_type" name="invoice_type" required>
                                <option value="driver" selected>Driver</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="insurance_company">Insurance Company</option>
                            </select>
        </div>

                        <div class="col-md-6 mb-3">
                            <label for="modal_invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="modal_invoice_date" name="invoice_date" value="{{ date('Y-m-d') }}" required>
                </div>
                    </div>

                    <div class="row" id="modal_driverSelectionRow">
                        <div class="col-md-12 mb-3">
                            <label for="modal_driver_id" class="form-label">Select Driver <span class="text-danger">*</span></label>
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
                                    <option value="{{ $car->id }}">{{ $car->make_model }} - {{ $car->registration_number }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="modal_challan_number" class="form-label">PCN/Challan Number</label>
                            <input type="text" class="form-control" id="modal_challan_number" name="challan_number" placeholder="Enter challan number">
                        </div>
                    </div>

                    <!-- Weekly Mileage Section (only for driver invoices) -->
                    <div class="row" id="modal_weeklyMileageRow" style="display: flex;">
                        <div class="col-md-6 mb-3">
                            <label for="modal_weekly_mileage" class="form-label">Weekly Mileage (miles)</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="modal_weekly_mileage" 
                                   name="weekly_mileage" 
                                   min="0"
                                   step="1"
                                   placeholder="Enter weekly mileage"
                                   oninput="handleModalMileageInput()">
                            <small class="text-muted">Enter the total mileage driven for this week. Penalty will be calculated automatically if limit is exceeded.</small>
                            <div id="modal_mileageLimitInfo" class="mt-2" style="display: none;">
                                <small class="text-info">
                                    <i class="bi bi-info-circle"></i> 
                                    <span id="modal_mileageLimitText"></span>
                                </small>
                            </div>
                            <div id="modal_mileagePenaltyInfo" class="mt-2" style="display: none;">
                                <small class="text-warning">
                                    <i class="bi bi-exclamation-triangle"></i> 
                                    <span id="modal_mileagePenaltyText"></span>
                                </small>
                            </div>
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
                            <input type="date" class="form-control" id="modal_period_start_date" name="period_start_date" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="modal_period_end_date" class="form-label">Period End Date</label>
                            <input type="date" class="form-control" id="modal_period_end_date" name="period_end_date" value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="modal_subtotal" class="form-label">Amount <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="modal_subtotal" name="subtotal" min="0" step="0.01" placeholder="0.00" required oninput="calculateModalTotal()">
                            <small class="text-muted">Enter invoice amount</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="modal_vat_checkbox" name="vat_checkbox" onchange="toggleModalVATField()">
                                <label class="form-check-label" for="modal_vat_checkbox">Add VAT</label>
                            </div>
                            <div id="modal_vat_field_container" style="display: none;">
                                <label for="modal_vat_percentage" class="form-label">VAT Percentage</label>
                                <input type="number" class="form-control" id="modal_vat_percentage" name="vat_percentage" value="0" min="0" max="100" step="0.01" placeholder="0.00" oninput="calculateModalTotal()">
                                <input type="hidden" id="modal_tax" name="tax" value="0">
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="modal_discount" class="form-label">Discount</label>
                            <input type="number" class="form-control" id="modal_discount" name="discount" value="0" min="0" step="0.01" placeholder="0.00" oninput="calculateModalTotal()">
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
                            <label for="modal_status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="modal_status" name="status" required>
                                <option value="sent" selected>Sent</option>
                                <option value="draft">Draft</option>
                                <option value="paid">Paid</option>
                                <option value="overdue">Overdue</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="modal_due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="modal_due_date" name="due_date" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                            <small class="text-muted">Can be set to past date for back-dated invoices</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="modal_notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="modal_notes" name="notes" rows="3" placeholder="Additional notes..."></textarea>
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

<!-- Create Car Expense Modal -->
<div class="modal fade" id="createExpenseModal" tabindex="-1" aria-labelledby="createExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createExpenseModalLabel"><i class="bi bi-cash-stack me-2"></i>Add Car Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.create', 0) : (auth()->user()->isManager() ? route('manager.cars.expenses.create', 0) : route('employee.cars.expenses.create', 0)) }}" method="GET" id="quickExpenseForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="quick_expense_car_id" class="form-label">Select Car <span class="text-danger">*</span></label>
                        <select class="form-select" id="quick_expense_car_id" name="car_id" required>
                            <option value="">Search and select car...</option>
                            @foreach(\App\Models\Car::orderBy('make_model')->get() as $car)
                                <option value="{{ $car->id }}">{{ $car->make_model }} - {{ $car->registration_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>After selecting car, you will be redirected to the expense creation page.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Continue to Add Expense</button>
                </div>
            </form>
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
    jQuery(document).ready(function($) {
        // Initialize Select2 when modal is shown
        $('#createInvoiceModal').on('shown.bs.modal', function() {
            // Show/hide fields based on invoice type
            const invoiceType = $('#modal_invoice_type').val();
            if (invoiceType === 'driver') {
                $('#modal_driverSelectionRow').show();
                $('#modal_weeklyMileageRow').show();
            } else {
                $('#modal_driverSelectionRow').hide();
                $('#modal_weeklyMileageRow').hide();
            }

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

        // Show/hide driver selection and weekly mileage based on invoice type
        $('#modal_invoice_type').on('change', function() {
            const driverRow = $('#modal_driverSelectionRow');
            const mileageRow = $('#modal_weeklyMileageRow');
            const driverSelect = $('#modal_driver_id');
            
            if ($(this).val() === 'driver') {
                driverRow.show();
                mileageRow.show();
                driverSelect.prop('required', true);
            } else {
                driverRow.hide();
                mileageRow.hide();
                driverSelect.prop('required', false);
                driverSelect.val(null).trigger('change');
            }
            if (typeof calculateModalTotal === 'function') {
                calculateModalTotal();
            }
        });

        // Set initial state when modal opens
        $('#createInvoiceModal').on('shown.bs.modal', function() {
            const invoiceType = $('#modal_invoice_type').val();
            if (invoiceType === 'driver') {
                $('#modal_driverSelectionRow').show();
                $('#modal_weeklyMileageRow').show();
            } else {
                $('#modal_driverSelectionRow').hide();
                $('#modal_weeklyMileageRow').hide();
            }
        });

        // Load booking info when driver/car is selected
        $('#modal_driver_id, #modal_car_id').on('change', function() {
            loadModalBookingInfo();
        });

        // Reset modal when closed
        $('#createInvoiceModal').on('hidden.bs.modal', function() {
            $('#quickInvoiceForm')[0].reset();
            $('#modal_penaltiesContainer').empty();
            $('#modal_invoiceSummaryCard').hide();
            $('#modal_mileageLimitInfo').hide();
            $('#modal_mileagePenaltyInfo').hide();
            $('#modal_weeklyMileageRow').hide();
            modalPenaltyIndex = 0;
        });

        // Auto-fill car when driver is selected (using driver data from options)
        $('#modal_driver_id').on('change', function() {
            const driverId = $(this).val();
            // Note: Car and amount will be filled from server-side when form loads
            // This is just a placeholder for future enhancement
        });

        $('#createExpenseModal').on('shown.bs.modal', function() {
            if (!$('#quick_expense_car_id').hasClass('select2-hidden-accessible')) {
                $('#quick_expense_car_id').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Search and select car...',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#createExpenseModal')
                });
            }
        });

        // Handle expense form submission - update URL with selected car ID
        $('#quickExpenseForm').on('submit', function(e) {
            const carId = $('#quick_expense_car_id').val();
            
            if (!carId) {
                e.preventDefault();
                alert('Please select a car');
                $('#quick_expense_car_id').focus();
                return false;
            }
            
            // Update form action with selected car ID (replace /0/ with /{carId}/)
            const baseUrl = $(this).attr('action');
            const newUrl = baseUrl.replace('/0/', '/' + carId + '/');
            $(this).attr('action', newUrl);
            
            // Remove car_id from query string since it's now in the URL
            $('#quick_expense_car_id').removeAttr('name');
        });

        // Handle invoice form submission
        $('#quickInvoiceForm').on('submit', function(e) {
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
    document.getElementById('modal_addPenaltyBtn').addEventListener('click', function() {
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

    // Load booking info to get weekly mileage limit
    function loadModalBookingInfo() {
        const driverId = $('#modal_driver_id').val();
        const carId = $('#modal_car_id').val();
        const invoiceType = $('#modal_invoice_type').val();
        
        if (invoiceType === 'driver' && driverId) {
            // Fetch booking info via AJAX
            $.ajax({
                url: '/admin/drivers/' + driverId + '/invoices/booking-info',
                method: 'GET',
                data: { car_id: carId },
                success: function(response) {
                    if (response.booking && response.booking.weekly_mileage_limit) {
                        $('#modal_mileageLimitInfo').show();
                        $('#modal_mileageLimitText').text('Weekly Limit: ' + response.booking.weekly_mileage_limit + ' miles');
                        $('#modal_weekly_mileage').data('limit', response.booking.weekly_mileage_limit);
                        
                        // Immediately calculate penalty if mileage is already entered
                        const currentMileage = parseFloat($('#modal_weekly_mileage').val()) || 0;
                        if (currentMileage > 0) {
                            calculateModalMileagePenalty();
                        }
                    } else {
                        $('#modal_mileageLimitInfo').hide();
                        $('#modal_mileageLimitText').text('');
                        $('#modal_weekly_mileage').data('limit', 0);
                        calculateModalMileagePenalty();
                    }
                },
                error: function() {
                    $('#modal_mileageLimitInfo').hide();
                    $('#modal_weekly_mileage').data('limit', 0);
                }
            });
        } else {
            $('#modal_mileageLimitInfo').hide();
            $('#modal_weekly_mileage').data('limit', 0);
        }
    }

    // Handle mileage input - load booking info if needed, then calculate penalty
    function handleModalMileageInput() {
        const weeklyMileage = parseFloat($('#modal_weekly_mileage').val()) || 0;
        const weeklyLimit = parseFloat($('#modal_weekly_mileage').data('limit')) || 0;
        const invoiceType = $('#modal_invoice_type').val();
        const driverId = $('#modal_driver_id').val();
        
        // If mileage is entered but limit not loaded, load booking info first
        if (weeklyMileage > 0 && invoiceType === 'driver' && driverId && weeklyLimit === 0) {
            loadModalBookingInfo();
            // Wait a bit for AJAX to complete, then calculate
            setTimeout(function() {
                calculateModalMileagePenalty();
            }, 500);
        } else {
            // Calculate immediately if limit is already loaded
            calculateModalMileagePenalty();
        }
    }

    // Calculate mileage penalty automatically
    function calculateModalMileagePenalty() {
        const weeklyMileage = parseFloat($('#modal_weekly_mileage').val()) || 0;
        const weeklyLimit = parseFloat($('#modal_weekly_mileage').data('limit')) || 0;
        
        // Remove existing mileage penalty if any
        $('#modal_penaltiesContainer .mileage-penalty').remove();
        
        if (weeklyMileage > 0 && weeklyLimit > 0 && weeklyMileage > weeklyLimit) {
            const extraMiles = Math.round(weeklyMileage - weeklyLimit);
            const penaltyAmount = extraMiles * 0.25; // £0.25 per mile
            
            $('#modal_mileagePenaltyInfo').show();
            $('#modal_mileagePenaltyText').text('Extra: ' + extraMiles + ' miles × £0.25 = £' + penaltyAmount.toFixed(2));
            
            // Add mileage penalty to penalties section
            const container = document.getElementById('modal_penaltiesContainer');
            const penaltyDiv = document.createElement('div');
            penaltyDiv.className = 'row mb-2 penalty-row mileage-penalty';
            penaltyDiv.dataset.index = modalPenaltyIndex;
            
            penaltyDiv.innerHTML = `
                <div class="col-md-5">
                    <input type="number" class="form-control penalty-amount" name="penalties[${modalPenaltyIndex}][amount]" value="${penaltyAmount.toFixed(2)}" min="0" step="0.01" placeholder="Amount" oninput="calculateModalTotal()" required readonly>
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control penalty-reason" name="penalties[${modalPenaltyIndex}][reason]" value="Extra Mileage (${extraMiles} miles × £0.25)" placeholder="Reason" maxlength="500" readonly>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-secondary" disabled>
                        <i class="bi bi-lock"></i>
                    </button>
                </div>
            `;
            
            container.appendChild(penaltyDiv);
            modalPenaltyIndex++;
        } else if (weeklyMileage > 0 && weeklyLimit > 0 && weeklyMileage <= weeklyLimit) {
            // Mileage is within limit
            $('#modal_mileagePenaltyInfo').hide();
            $('#modal_mileagePenaltyText').text('');
        } else if (weeklyMileage > 0 && weeklyLimit === 0) {
            // Mileage entered but limit not loaded yet
            $('#modal_mileagePenaltyInfo').show();
            $('#modal_mileagePenaltyText').text('Loading booking info...');
        } else {
            $('#modal_mileagePenaltyInfo').hide();
            $('#modal_mileagePenaltyText').text('');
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

    // Additional handler for calculations (runs after Select2 initialization)
    $(document).on('shown.bs.modal', '#createInvoiceModal', function() {
        calculateModalTotal();
        const invoiceType = $('#modal_invoice_type').val() || 'driver';
        if (invoiceType === 'driver') {
            loadModalBookingInfo();
        }
    });
</script>
@endpush
@endsection
