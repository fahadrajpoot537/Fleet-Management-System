@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Dashboard</li>
@endsection

@push('styles')
    <style>
        /* Modern Professional Dashboard - H-care Inspired */
        .dashboard-container {
            padding: 0;
        }

        /* Stats Cards Row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border: 1px solid var(--card-border);
            transition: all 0.3s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        }

        .stat-card .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .stat-card .stat-icon.purple {
            background: rgba(37, 150, 190, 0.12);
            color: #2596be;
        }

        .stat-card .stat-icon.cyan {
            background: rgba(14, 165, 233, 0.12);
            color: #0ea5e9;
        }

        .stat-card .stat-icon.orange {
            background: rgba(249, 115, 22, 0.12);
            color: #f97316;
        }

        .stat-card .stat-icon.rose {
            background: rgba(244, 63, 94, 0.12);
            color: #f43f5e;
        }

        .stat-card .stat-icon.green {
            background: rgba(16, 185, 129, 0.12);
            color: #10b981;
        }

        .stat-card .stat-icon.amber {
            background: rgba(245, 158, 11, 0.12);
            color: #f59e0b;
        }

        .stat-card .stat-content {
            flex: 1;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--body-text);
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }

        .stat-card .stat-label {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 500;
        }

        .stat-card .stat-menu {
            position: absolute;
            top: 1rem;
            right: 1rem;
            color: #94a3b8;
            font-size: 1.25rem;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .stat-card:hover .stat-menu {
            opacity: 1;
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .chart-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--card-border);
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--body-text);
            margin: 0;
        }

        .chart-filter {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chart-filter select {
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--card-border);
            border-radius: 8px;
            background: var(--card-bg);
            color: var(--body-text);
            font-size: 0.8rem;
            cursor: pointer;
        }

        /* Donut Chart Card */
        .donut-chart-card {
            display: flex;
            flex-direction: column;
        }

        .donut-chart-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem 0;
        }

        .donut-chart-legend {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--body-text);
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 0.25rem;
        }

        .quick-actions::-webkit-scrollbar {
            height: 4px;
        }

        .quick-actions::-webkit-scrollbar-thumb {
            background: var(--sidebar-border);
            border-radius: 2px;
        }

        .quick-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid var(--card-border);
            background: var(--card-bg);
            color: var(--body-text);
            white-space: nowrap;
            flex-shrink: 0;
        }

        .quick-action-btn:hover {
            border-color: #2596be;
            color: #2596be;
            box-shadow: 0 4px 12px rgba(37, 150, 190, 0.15);
        }

        .quick-action-btn i {
            font-size: 1rem;
        }

        /* Bottom Section */
        .bottom-section {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        /* Car Performance Table */
        .performance-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--card-border);
        }

        .performance-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .performance-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--body-text);
            margin: 0;
        }

        .performance-badge {
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .performance-table {
            width: 100%;
        }

        .performance-table th {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.75rem 0.5rem;
            border-bottom: 1px solid var(--card-border);
        }

        .performance-table td {
            padding: 0.875rem 0.5rem;
            border-bottom: 1px solid var(--card-border);
            font-size: 0.875rem;
            color: var(--body-text);
        }

        .performance-table tr:last-child td {
            border-bottom: none;
        }

        /* Status Cards */
        .status-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--card-border);
        }

        .status-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .status-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .status-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--body-text);
            margin: 0;
        }

        .status-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .status-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .status-item-label {
            font-size: 0.875rem;
            color: var(--body-text);
        }

        .status-item-value {
            font-size: 1rem;

            font-weight: 600;
            color: var(--body-text);
        }

        /* Highlight Card */
        .highlight-card {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%);
            border-radius: 16px;
            padding: 1.5rem;
            font-weight: 600;
            color: var(--body-text);
        }

        /* Highlight Card */
        .highlight-card {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%);
            border-radius: 16px;
            padding: 1.5rem;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .highlight-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        }

        .highlight-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            position: relative;
        }

        .highlight-label {
            font-size: 0.9rem;
            opacity: 0.9;
            position: relative;
        }

        .highlight-chart {
            margin-top: 1rem;
            height: 60px;
            position: relative;
        }

        /* Documents Expiry */
        .expiry-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .expiry-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.25rem;
            border: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .expiry-card:hover {
            border-color: #2596be;
            transform: translateY(-2px);
        }

        .expiry-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .expiry-icon.warning {
            background: rgba(245, 158, 11, 0.12);
            color: #f59e0b;
        }

        .expiry-icon.purple {
            background: rgba(168, 85, 247, 0.12);
            color: #a855f7;
        }

        .expiry-icon.danger {
            background: rgba(239, 68, 68, 0.12);
            color: #ef4444;
        }

        .expiry-content {
            flex: 1;
        }

        .expiry-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--body-text);
        }

        .expiry-label {
            font-size: 0.8rem;
            color: #64748b;
        }

        /* Repairs Section */
        .repairs-section {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--card-border);
            margin-bottom: 1.5rem;
        }

        .repairs-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .repairs-title {
            font-size: 1rem;
            font-weight: 600;
            color: #ef4444;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .repair-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem;
        }

        .repair-card {
            display: flex;
            background: var(--body-bg);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .repair-card-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            background: var(--sidebar-hover);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 2rem;
        }

        .repair-card-content {
            padding: 1rem;
            flex: 1;
        }

        .repair-card-title {
            font-weight: 600;
            color: var(--body-text);
            margin-bottom: 0.25rem;
        }

        .repair-card-reg {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 0.5rem;
        }

        .repair-card-reason {
            font-size: 0.8rem;
            color: #ef4444;
            display: flex;
            align-items: flex-start;
            gap: 0.25rem;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .charts-section {
                grid-template-columns: 1fr;
            }

            .bottom-section {
                grid-template-columns: 1fr;
            }

            .expiry-section {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-row {
                grid-template-columns: 1fr;
            }

            .expiry-section {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                flex-direction: row;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
@endpush

@section('content')
    <div class="dashboard-container">

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.create') : (auth()->user()->isManager() ? route('manager.cars.create') : route('employee.cars.create')) }}"
                class="quick-action-btn">
                <i class="bi bi-plus-lg"></i>Add Car
            </a>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.create') : (auth()->user()->isManager() ? route('manager.drivers.create') : route('employee.drivers.create')) }}"
                class="quick-action-btn">
                <i class="bi bi-person-plus"></i>Add Driver
            </a>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create') : (auth()->user()->isManager() ? route('manager.bookings.create') : route('employee.bookings.create')) }}"
                class="quick-action-btn">
                <i class="bi bi-calendar-plus"></i>New Booking
            </a>
            <button type="button" class="quick-action-btn" data-bs-toggle="modal" data-bs-target="#createInvoiceModal">
                <i class="bi bi-receipt"></i>Create Invoice
            </button>
            <button type="button" class="quick-action-btn" data-bs-toggle="modal" data-bs-target="#createExpenseModal">
                <i class="bi bi-wallet2"></i>Add Expense
            </button>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.ledger.consolidated') : (auth()->user()->isManager() ? route('manager.ledger.consolidated') : route('employee.ledger.consolidated')) }}"
                class="quick-action-btn">
                <i class="bi bi-journal-text"></i>View Ledger
            </a>
            <button type="button" class="quick-action-btn" data-bs-toggle="modal" data-bs-target="#createReceiptModal">
                <i class="bi bi-receipt-cutoff"></i>Create Receipt
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="stats-row">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}"
                class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-car-front"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ number_format($totalCars ?? 0) }}</div>
                    <div class="stat-label">Total Cars</div>
                </div>
                <i class="bi bi-three-dots stat-menu"></i>
            </a>

            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}"
                class="stat-card">
                <div class="stat-icon cyan">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ number_format($totalDrivers ?? 0) }}</div>
                    <div class="stat-label">Total Drivers</div>
                </div>
                <i class="bi bi-three-dots stat-menu"></i>
            </a>

            <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.index') : (auth()->user()->isManager() ? route('manager.bookings.index') : route('employee.bookings.index')) }}"
                class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ number_format($activeBookings ?? 0) }}</div>
                    <div class="stat-label">Active Bookings</div>
                </div>
                <i class="bi bi-three-dots stat-menu"></i>
            </a>

            <a href="{{ auth()->user()->isAdmin() ? route('admin.invoices.index', ['status' => 'pending']) : (auth()->user()->isManager() ? route('manager.invoices.index', ['status' => 'pending']) : route('employee.invoices.index', ['status' => 'pending'])) }}"
                class="stat-card">
                <div class="stat-icon rose">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value text-danger">£{{ number_format($pendingInvoicesAmount ?? 0, 0) }}</div>
                    <div class="stat-label">Pending ({{ $pendingInvoicesCount ?? 0 }})</div>
                </div>
                <i class="bi bi-three-dots stat-menu"></i>
            </a>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <!-- Income vs Expenses Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Income vs Expenses Trend</h3>
                    <div class="chart-filter">
                        <select id="trendPeriod">
                            <option value="months">Show by months</option>
                            <option value="weeks">Show by weeks</option>
                        </select>
                    </div>
                </div>
                <div style="height: 280px;">
                    <canvas id="incomeExpenseChart"></canvas>
                </div>
            </div>

            <!-- Car Status Donut -->
            <div class="chart-card donut-chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Car Status</h3>
                </div>
                <div class="donut-chart-container">
                    <div style="width: 180px; height: 180px; position: relative;">
                        <canvas id="carStatusChart"></canvas>
                        <div
                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--body-text);">{{ $totalCars ?? 0 }}
                            </div>
                            <div style="font-size: 0.75rem; color: #64748b;">Total</div>
                        </div>
                    </div>
                </div>
                <div class="donut-chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #4eb387;"></span>
                        <span>Available ({{ $availableCars ?? 0 }})</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #2596be;"></span>
                        <span>Rented ({{ $rentedCars ?? 0 }})</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #f59e0b;"></span>
                        <span>Repair ({{ $repairCars ?? 0 }})</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="bottom-section">
            <!-- Car Performance Table -->
            @if(!empty($carProfitLoss) && count($carProfitLoss) > 0)
                <div class="performance-card">
                    <div class="performance-header">
                        <h3 class="performance-title">Car Performance</h3>
                        <span
                            class="performance-badge {{ ($netProfitLoss ?? 0) >= 0 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                            Net: {{ ($netProfitLoss ?? 0) >= 0 ? '+' : '' }}£{{ number_format($netProfitLoss ?? 0, 0) }}
                        </span>
                    </div>
                    <table class="performance-table">
                        <thead>
                            <tr>
                                <th>Car</th>
                                <th style="text-align: right;">Income</th>
                                <th style="text-align: right;">Expenses</th>
                                <th style="text-align: right;">P/L</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(array_slice($carProfitLoss, 0, 5) as $carData)
                                <tr>
                                    <td>
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.show', $carData['car']->id) : (auth()->user()->isManager() ? route('manager.cars.show', $carData['car']->id) : route('employee.cars.show', $carData['car']->id)) }}"
                                            class="text-decoration-none" style="color: var(--body-text);">
                                            <strong>{{ $carData['car']->make_model }}</strong>
                                            <div style="font-size: 0.75rem; color: #64748b;">
                                                {{ $carData['car']->registration_number }}
                                            </div>
                                        </a>
                                    </td>
                                    <td style="text-align: right; color: #10b981;">£{{ number_format($carData['revenue'], 0) }}</td>
                                    <td style="text-align: right; color: #ef4444;">£{{ number_format($carData['expenses'], 0) }}
                                    </td>
                                    <td
                                        style="text-align: right; font-weight: 600; color: {{ $carData['profit_loss'] >= 0 ? '#10b981' : '#ef4444' }};">
                                        {{ $carData['profit_loss'] >= 0 ? '+' : '' }}£{{ number_format($carData['profit_loss'], 0) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="performance-card">
                    <div class="performance-header">
                        <h3 class="performance-title">Car Performance</h3>
                    </div>
                    <div style="text-align: center; padding: 2rem; color: #64748b;">
                        <i class="bi bi-bar-chart" style="font-size: 2rem; opacity: 0.5;"></i>
                        <p style="margin-top: 0.5rem;">No performance data yet</p>
                    </div>
                </div>
            @endif

            <!-- Financial Summary -->
            <div class="status-card">
                <div class="status-header">
                    <div class="status-icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h3 class="status-title">Financial Overview</h3>
                </div>
                <div class="status-list">
                    <div class="status-item">
                        <span class="status-item-label">Paid Income</span>
                        <span class="status-item-value"
                            style="color: #10b981;">£{{ number_format($totalPaidIncome ?? 0, 0) }}</span>
                    </div>
                    <div class="status-item">
                        <span class="status-item-label">Expenses</span>
                        <span class="status-item-value"
                            style="color: #ef4444;">£{{ number_format($totalExpenses ?? 0, 0) }}</span>
                    </div>
                    <div class="status-item">
                        <span class="status-item-label">Unpaid</span>
                        <span class="status-item-value"
                            style="color: #f59e0b;">£{{ number_format($totalUnpaidAmount ?? 0, 0) }}</span>
                    </div>
                    <div class="status-item">
                        <span class="status-item-label">Security Deposits</span>
                        <span class="status-item-value"
                            style="color: #0ea5e9;">£{{ number_format($totalSecurityDeposits ?? 0, 0) }}</span>
                    </div>
                </div>
            </div>

            <!-- Highlight Card -->
            <div class="highlight-card">
                <div class="highlight-value">{{ ($carsInProfit ?? 0) + ($carsInLoss ?? 0) }}</div>
                <div class="highlight-label">Cars this month</div>
                <div class="highlight-chart">
                    <canvas id="highlightChart"></canvas>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 0.5rem; font-size: 0.8rem;">
                    <span><i class="bi bi-circle-fill" style="font-size: 6px; color: #4eb387;"></i> {{ $carsInProfit ?? 0 }}
                        Profit</span>
                    <span><i class="bi bi-circle-fill" style="font-size: 6px; color: rgba(255,255,255,0.5);"></i>
                        {{ $carsInLoss ?? 0 }} Loss</span>
                </div>
            </div>
        </div>

        <!-- Documents Expiry -->
        <div class="expiry-section">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['expiry_type' => 'mot']) : (auth()->user()->isManager() ? route('manager.cars.index', ['expiry_type' => 'mot']) : route('employee.cars.index', ['expiry_type' => 'mot'])) }}"
                class="expiry-card">
                <div class="expiry-icon warning">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="expiry-content">
                    <div class="expiry-value">{{ $motExpiringCars ?? 0 }}</div>
                    <div class="expiry-label">MOT Expiring (30 days)</div>
                </div>
            </a>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['expiry_type' => 'phv']) : (auth()->user()->isManager() ? route('manager.cars.index', ['expiry_type' => 'phv']) : route('employee.cars.index', ['expiry_type' => 'phv'])) }}"
                class="expiry-card">
                <div class="expiry-icon purple">
                    <i class="bi bi-card-checklist"></i>
                </div>
                <div class="expiry-content">
                    <div class="expiry-value">{{ $phvExpiringCars ?? 0 }}</div>
                    <div class="expiry-label">PHV Expiring (30 days)</div>
                </div>
            </a>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index', ['expiry_type' => 'road_tax']) : (auth()->user()->isManager() ? route('manager.cars.index', ['expiry_type' => 'road_tax']) : route('employee.cars.index', ['expiry_type' => 'road_tax'])) }}"
                class="expiry-card">
                <div class="expiry-icon danger">
                    <i class="bi bi-currency-pound"></i>
                </div>
                <div class="expiry-content">
                    <div class="expiry-value">{{ $roadTaxExpiringCars ?? 0 }}</div>
                    <div class="expiry-label">Road Tax Expiring (30 days)</div>
                </div>
            </a>
        </div>

        <!-- Cars in Repair -->
        @if($repairCarsWithDescriptions->count() > 0)
            <div class="repairs-section">
                <div class="repairs-header">
                    <h3 class="repairs-title">
                        <i class="bi bi-tools"></i>
                        Cars in Repair ({{ $repairCarsWithDescriptions->count() }})
                    </h3>
                </div>
                <div class="repair-cards">
                    @foreach($repairCarsWithDescriptions as $car)
                        <div class="repair-card">
                            @if($car->images->count() > 0)
                                <img src="{{ asset('storage/' . $car->images->first()->image_path) }}" alt="{{ $car->make_model }}"
                                    class="repair-card-img">
                            @else
                                <div class="repair-card-img">
                                    <i class="bi bi-car-front"></i>
                                </div>
                            @endif
                            <div class="repair-card-content">
                                <div class="repair-card-title">{{ $car->make_model }}</div>
                                <div class="repair-card-reg">{{ $car->registration_number }}</div>
                                @if($car->status_reason)
                                    <div class="repair-card-reason">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ Str::limit($car->status_reason, 40) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Create Invoice Modal -->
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

                        <!-- Weekly Mileage Section -->
                        <div class="row" id="modal_weeklyMileageRow" style="display: flex;">
                            <div class="col-md-6 mb-3">
                                <label for="modal_weekly_mileage" class="form-label">Weekly Mileage (miles)</label>
                                <input type="number" class="form-control" id="modal_weekly_mileage" name="weekly_mileage"
                                    min="0" step="1" placeholder="Enter weekly mileage" oninput="handleModalMileageInput()">
                                <small class="text-muted">Enter the total mileage driven for this week.</small>
                                <div id="modal_mileageLimitInfo" class="mt-2" style="display: none;">
                                    <small class="text-info"><i class="bi bi-info-circle"></i> <span
                                            id="modal_mileageLimitText"></span></small>
                                </div>
                                <div id="modal_mileagePenaltyInfo" class="mt-2" style="display: none;">
                                    <small class="text-warning"><i class="bi bi-exclamation-triangle"></i> <span
                                            id="modal_mileagePenaltyText"></span></small>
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
                                    <label for="modal_vat_percentage" class="form-label">VAT %</label>
                                    <input type="number" class="form-control" id="modal_vat_percentage"
                                        name="vat_percentage" value="0" min="0" max="100" step="0.01"
                                        oninput="calculateModalTotal()">
                                    <input type="hidden" id="modal_tax" name="tax" value="0">
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="modal_discount" class="form-label">Discount</label>
                                <input type="number" class="form-control" id="modal_discount" name="discount" value="0"
                                    min="0" step="0.01" oninput="calculateModalTotal()">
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
                            <div id="modal_penaltiesContainer"></div>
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
                                    value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="modal_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="modal_notes" name="notes" rows="2"
                                placeholder="Additional notes..."></textarea>
                        </div>

                        <!-- Invoice Summary -->
                        <div class="card mt-4" id="modal_invoiceSummaryCard" style="display: none;">
                            <div class="card-header">
                                <h6 class="mb-0">Invoice Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th>Description</th>
                                                <th class="text-end">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="modal_summaryTableBody"></tbody>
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
    <div class="modal fade" id="createExpenseModal" tabindex="-1" aria-labelledby="createExpenseModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createExpenseModalLabel"><i class="bi bi-cash-stack me-2"></i>Add Car
                        Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form
                    action="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.create', 0) : (auth()->user()->isManager() ? route('manager.cars.expenses.create', 0) : route('employee.cars.expenses.create', 0)) }}"
                    method="GET" id="quickExpenseForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="quick_expense_car_id" class="form-label">Select Car <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="quick_expense_car_id" name="car_id" required>
                                <option value="">Search and select car...</option>
                                @foreach(\App\Models\Car::orderBy('make_model')->get() as $car)
                                    <option value="{{ $car->id }}">{{ $car->make_model }} - {{ $car->registration_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>After selecting car, you will be redirected to the expense
                            creation page.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Receipt Modal -->
    <div class="modal fade" id="createReceiptModal" tabindex="-1" aria-labelledby="createReceiptModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #2596be 0%, #4eb387 60%); color: white;">
                    <h5 class="modal-title" id="createReceiptModalLabel"><i class="bi bi-receipt-cutoff me-2"></i>Create
                        Receipt</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form
                    action="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.store', 0) : (auth()->user()->isManager() ? route('manager.drivers.payments.store', 0) : route('employee.drivers.payments.store', 0)) }}"
                    method="POST" id="quickReceiptForm">
                    @csrf
                    <div class="modal-body">
                        <!-- Driver Selection -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="receipt_driver_id" class="form-label">Select Driver <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="receipt_driver_id" name="driver_id" required>
                                    <option value="">Search and select driver...</option>
                                    @foreach(\App\Models\Driver::orderBy('name')->get() as $drv)
                                        <option value="{{ $drv->id }}">{{ $drv->name }} - {{ $drv->phone }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="receipt_invoice_id" class="form-label">Invoice (Optional)</label>
                                <select class="form-select" id="receipt_invoice_id" name="invoice_id">
                                    <option value="">Select invoice or leave empty</option>
                                </select>
                            </div>
                        </div>

                        <!-- Invoice Info -->
                        <div id="receipt_invoice_info" class="mb-3" style="display: none;">
                            <div class="alert alert-info p-2 mb-0" style="font-size: 0.85rem;">
                                <div id="receipt_invoice_details"></div>
                            </div>
                        </div>

                        <!-- Type & Dates -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="receipt_payment_type" class="form-label">Receipt Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="receipt_payment_type" name="payment_type" required>
                                    <option value="weekly" selected>Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="receipt_payment_date" class="form-label">Payment Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="receipt_payment_date" name="payment_date"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="receipt_due_date" class="form-label">Due Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="receipt_due_date" name="due_date"
                                    value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                                <div id="r_late_fee_info" class="alert alert-danger mt-2 p-2"
                                    style="font-size: 0.85rem; display: none;">
                                    <strong><i class="bi bi-exclamation-triangle"></i> Late Fee:</strong>
                                    <span id="r_late_fee_text"></span> = <strong id="r_late_fee_amount">£0.00</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Penalty -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="receipt_penalty_amount" class="form-label">Penalty Amount (£)</label>
                                <input type="number" class="form-control" id="receipt_penalty_amount" name="penalty_amount"
                                    min="0" step="0.01" placeholder="0.00" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="receipt_penalty_reason" class="form-label">Penalty Reason</label>
                                <input type="text" class="form-control" id="receipt_penalty_reason" name="penalty_reason"
                                    placeholder="e.g., Late payment">
                            </div>
                        </div>

                        <!-- Base Amount & Status -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="receipt_base_amount" class="form-label">Base Amount (£) <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="receipt_base_amount" name="base_amount"
                                    min="0" step="0.01" placeholder="0.00" required>
                            </div>
                            <div class="col-md-6">
                                <label for="receipt_status" class="form-label">Status <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="receipt_status" name="status" required>
                                    <option value="paid" selected>Paid</option>
                                    <option value="pending">Pending</option>
                                    <option value="overdue">Overdue</option>
                                </select>
                            </div>
                        </div>

                        <!-- Right-Off -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="receipt_right_off_amount" class="form-label">Right-Off Amount (£)</label>
                                <input type="number" class="form-control" id="receipt_right_off_amount"
                                    name="right_off_amount" min="0" step="0.01" placeholder="0.00" value="0">
                                <small class="text-muted">Amount to waive/forgive</small>
                            </div>
                            <div class="col-md-6">
                                <label for="receipt_right_off_reason" class="form-label">Right-Off Reason</label>
                                <input type="text" class="form-control" id="receipt_right_off_reason"
                                    name="right_off_reason" placeholder="Reason for right-off">
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="receipt_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="receipt_notes" name="notes" rows="2"
                                placeholder="Payment notes..."></textarea>
                        </div>

                        <!-- Summary Card - Same as Original Create Form -->
                        <div class="card border-0" style="background-color: #f8f9fa;">
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Amount Paid Now:</span>
                                    <span id="r_base_display">£0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Penalty:</span>
                                    <span id="r_penalty_display" class="text-danger">+ £0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Right-Off:</span>
                                    <span id="r_rightoff_display" class="text-success">- £0.00</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <span><strong>Invoice Outstanding:</strong></span>
                                    <span id="r_outstanding_display">£0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><strong>Remaining After Payment:</strong></span>
                                    <span id="r_remaining_display">£0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><strong>Paid Now:</strong></span>
                                    <span id="r_total_display" class="fw-bold text-success fs-5">£0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"
                            style="background: linear-gradient(135deg, #2596be 0%, #4eb387 60%); border: none; color: white;">
                            <i class="bi bi-check-circle me-1"></i>Create Receipt
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            // Chart.js Configurations
            document.addEventListener('DOMContentLoaded', function () {
                // Theme-aware colors
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                const textColor = isDark ? '#94a3b8' : '#64748b';
                const gridColor = isDark ? 'rgba(148, 163, 184, 0.1)' : 'rgba(100, 116, 139, 0.1)';

                // Income vs Expenses Chart
                const incomeExpenseCtx = document.getElementById('incomeExpenseChart');
                if (incomeExpenseCtx) {
                    new Chart(incomeExpenseCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [
                                {
                                    label: 'Income',
                                    data: [{{ $totalPaidIncome ?? 0 }}/6, {{ $totalPaidIncome ?? 0 }}/5, {{ $totalPaidIncome ?? 0 }}/4, {{ $totalPaidIncome ?? 0 }}/3, {{ $totalPaidIncome ?? 0 }}/2, {{ $totalPaidIncome ?? 0 }}],
                                        backgroundColor: '#2596be',
                                        borderRadius: 6,
                                        barPercentage: 0.7,
                                                                },
                                {
                                    label: 'Expenses',
                                    data: [{{ $totalExpenses ?? 0 }}/6, {{ $totalExpenses ?? 0 }}/5, {{ $totalExpenses ?? 0 }}/4, {{ $totalExpenses ?? 0 }}/3, {{ $totalExpenses ?? 0 }}/2, {{ $totalExpenses ?? 0 }}],
                                        backgroundColor: '#4eb387',
                                        borderRadius: 6,
                                        barPercentage: 0.7,
                                                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    align: 'end',
                                    labels: {
                                        color: textColor,
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        padding: 20
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: { color: textColor }
                                },
                                y: {
                                    grid: { color: gridColor },
                                    ticks: { color: textColor }
                                }
                            }
                        }
                    });
                }

                // Car Status Donut Chart
                const carStatusCtx = document.getElementById('carStatusChart');
                if (carStatusCtx) {
                    new Chart(carStatusCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Available', 'Rented', 'Repair'],
                            datasets: [{
                                data: [{{ $availableCars ?? 0 }}, {{ $rentedCars ?? 0 }}, {{ $repairCars ?? 0 }}],
                                backgroundColor: ['#4eb387', '#2596be', '#f59e0b'],
                                borderWidth: 0,
                                cutout: '75%'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }

                // Highlight Mini Chart
                const highlightCtx = document.getElementById('highlightChart');
                if (highlightCtx) {
                    new Chart(highlightCtx, {
                        type: 'line',
                        data: {
                            labels: ['', '', '', '', '', ''],
                            datasets: [{
                                data: [{{ $carsInProfit ?? 0 }}/3, {{ $carsInProfit ?? 0 }}/2, {{ $carsInProfit ?? 0 }}/1.5, {{ $carsInProfit ?? 0 }}/1.2, {{ $carsInProfit ?? 0 }}/1.1, {{ $carsInProfit ?? 0 }}],
                                    borderColor: 'rgba(255,255,255,0.8)',
                                    backgroundColor: 'rgba(255,255,255,0.1)',
                                    fill: true,
                                    tension: 0.4,
                                    borderWidth: 2,
                                    pointRadius: 0
                                                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                x: { display: false },
                                y: { display: false }
                            }
                        }
                    });
                }
            });

            // Modal and Form Scripts
            jQuery(document).ready(function ($) {
                $('#createInvoiceModal').on('shown.bs.modal', function () {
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

                $('#modal_invoice_type').on('change', function () {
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

                // Use 'change' event for both native and Select2
                $('#modal_driver_id').on('change select2:select select2:clear', function () {
                    loadModalBookingInfo();
                });

                $('#modal_car_id').on('change select2:select select2:clear', function () {
                    loadModalBookingInfo();
                });

                $('#createInvoiceModal').on('hidden.bs.modal', function () {
                    $('#quickInvoiceForm')[0].reset();
                    $('#modal_penaltiesContainer').empty();
                    $('#modal_invoiceSummaryCard').hide();
                    $('#modal_mileageLimitInfo').hide();
                    $('#modal_mileagePenaltyInfo').hide();
                    $('#modal_weeklyMileageRow').hide();
                    modalPenaltyIndex = 0;
                    modalOriginalBaseAmount = 0;
                });

                $('#createExpenseModal').on('shown.bs.modal', function () {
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

                $('#quickExpenseForm').on('submit', function (e) {
                    const carId = $('#quick_expense_car_id').val();
                    if (!carId) {
                        e.preventDefault();
                        alert('Please select a car');
                        return false;
                    }
                    const baseUrl = $(this).attr('action');
                    const newUrl = baseUrl.replace('/0/', '/' + carId + '/');
                    $(this).attr('action', newUrl);
                    $('#quick_expense_car_id').removeAttr('name');
                });

                $('#quickInvoiceForm').on('submit', function (e) {
                    const invoiceType = $('#modal_invoice_type').val();
                    const driverId = $('#modal_driver_id').val();

                    if (invoiceType === 'driver' && !driverId) {
                        e.preventDefault();
                        alert('Please select a driver');
                        return false;
                    }

                    const baseUrl = $(this).attr('action');
                    const finalDriverId = invoiceType === 'driver' && driverId ? driverId : 0;
                    const newUrl = baseUrl.replace('/0', '/' + finalDriverId);
                    $(this).attr('action', newUrl);
                });

                // Create Receipt Modal - Variables
                let receiptCurrentInvoice = null;
                let receiptOriginalBase = 0;
                let receiptCurrentLateFee = 0;

                $('#createReceiptModal').on('shown.bs.modal', function () {
                    if (!$('#receipt_driver_id').hasClass('select2-hidden-accessible')) {
                        $('#receipt_driver_id').select2({
                            theme: 'bootstrap-5',
                            placeholder: 'Search and select driver...',
                            allowClear: true,
                            width: '100%',
                            dropdownParent: $('#createReceiptModal')
                        });
                    }
                });

                $('#createReceiptModal').on('hidden.bs.modal', function () {
                    $('#quickReceiptForm')[0].reset();
                    $('#receipt_invoice_id').html('<option value="">Select invoice or leave empty</option>');
                    $('#receipt_invoice_info').hide();
                    $('#r_late_fee_info').hide();
                    receiptCurrentInvoice = null;
                    receiptOriginalBase = 0;
                    receiptCurrentLateFee = 0;
                    if ($('#receipt_driver_id').hasClass('select2-hidden-accessible')) {
                        $('#receipt_driver_id').val(null).trigger('change');
                    }
                    calculateReceiptTotal();
                });

                // Calculate receipt total - matches original create form logic
                function calculateReceiptTotal() {
                    const base = parseFloat($('#receipt_base_amount').val()) || 0;
                    const penalty = parseFloat($('#receipt_penalty_amount').val()) || 0;
                    const rightOff = parseFloat($('#receipt_right_off_amount').val()) || 0;

                    // Invoice remaining from selected invoice
                    const invoiceRemaining = receiptCurrentInvoice ? parseFloat(receiptCurrentInvoice.remaining || 0) : 0;

                    // Invoice outstanding = remaining + late fee (if any)
                    const invoiceOutstanding = Math.max(0, invoiceRemaining + receiptCurrentLateFee);

                    // Total being applied = base + right_off
                    const totalApplied = base + rightOff;

                    // Remaining after this payment
                    const remainingAfter = Math.max(0, invoiceOutstanding - totalApplied);

                    // Update displays
                    $('#r_base_display').text('£' + base.toFixed(2));
                    $('#r_penalty_display').text('+ £' + penalty.toFixed(2));
                    $('#r_rightoff_display').text('- £' + rightOff.toFixed(2));
                    $('#r_outstanding_display').text('£' + invoiceOutstanding.toFixed(2));
                    $('#r_remaining_display').text('£' + remainingAfter.toFixed(2));
                    $('#r_total_display').text('£' + base.toFixed(2));
                }

                // Driver change - load invoices
                $('#receipt_driver_id').on('change', function () {
                    const driverId = $(this).val();
                    const invoiceSelect = $('#receipt_invoice_id');

                    invoiceSelect.html('<option value="">Select invoice or leave empty</option>');
                    $('#receipt_invoice_info').hide();
                    $('#r_late_fee_info').hide();
                    receiptCurrentInvoice = null;
                    receiptOriginalBase = 0;
                    receiptCurrentLateFee = 0;
                    $('#receipt_base_amount').val('');
                    $('#receipt_penalty_amount').val('0');
                    $('#receipt_due_date').val('{{ date('Y-m-d', strtotime('+7 days')) }}');
                    calculateReceiptTotal();

                    if (driverId) {
                        // Fetch invoices for this driver
                        fetch(`/admin/drivers/${driverId}/payments/details/invoice?get_all=1`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.invoices && data.invoices.length > 0) {
                                    data.invoices.forEach(inv => {
                                        invoiceSelect.append(`<option value="${inv.id}" data-total="${inv.total}" data-remaining="${inv.remaining}" data-due="${inv.due_date || ''}" data-paid="${inv.paid}">${inv.number} - Total: £${inv.total.toFixed(2)} | Remaining: £${inv.remaining.toFixed(2)}</option>`);
                                    });
                                }
                            })
                            .catch(err => console.log('Could not load invoices'));
                    }
                });

                // Invoice change - auto-fill amounts
                $('#receipt_invoice_id').on('change', function () {
                    const selected = $(this).find(':selected');
                    const invoiceId = selected.val();

                    if (!invoiceId) {
                        $('#receipt_invoice_info').hide();
                        $('#r_late_fee_info').hide();
                        receiptCurrentInvoice = null;
                        receiptOriginalBase = 0;
                        receiptCurrentLateFee = 0;
                        $('#receipt_base_amount').val('');
                        $('#receipt_right_off_amount').val('0');
                        $('#receipt_penalty_amount').val('0');
                        calculateReceiptTotal();
                        return;
                    }

                    const total = parseFloat(selected.data('total')) || 0;
                    const remaining = parseFloat(selected.data('remaining')) || 0;
                    const paid = parseFloat(selected.data('paid')) || 0;
                    const dueDate = selected.data('due') || '';

                    // Store current invoice for calculations
                    receiptCurrentInvoice = { total: total, remaining: remaining, paid: paid };

                    // Display invoice info
                    $('#receipt_invoice_info').show();
                    $('#receipt_invoice_details').html(`Invoice Total: <strong>£${total.toFixed(2)}</strong> | Paid: £${paid.toFixed(2)} | <strong>Remaining: £${remaining.toFixed(2)}</strong>`);

                    // Auto-fill base amount with remaining
                    receiptOriginalBase = remaining;
                    $('#receipt_base_amount').val(remaining.toFixed(2));

                    // Auto-fill due date and trigger late fee check
                    if (dueDate) {
                        $('#receipt_due_date').val(dueDate);
                        // Trigger due date change to check for late fee
                        $('#receipt_due_date').trigger('change');
                    }

                    // Reset right-off
                    $('#receipt_right_off_amount').val('0');

                    calculateReceiptTotal();
                });

                // Due date change - calculate late fee (£15/day)
                $('#receipt_due_date').on('change', function () {
                    const driverId = $('#receipt_driver_id').val();
                    const dueDateValue = $(this).val();

                    if (!dueDateValue || !driverId) {
                        $('#r_late_fee_info').hide();
                        receiptCurrentLateFee = 0;
                        return;
                    }

                    // Call API to calculate late fee
                    fetch(`/admin/drivers/${driverId}/payments/calculate-late-fee`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        body: JSON.stringify({ due_date: dueDateValue })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.late_fee > 0) {
                                // Show late fee info
                                $('#r_late_fee_info').show();
                                $('#r_late_fee_text').text(`${data.days_overdue} days × £15/day`);
                                $('#r_late_fee_amount').text('£' + data.late_fee.toFixed(2));

                                // Auto-set penalty amount
                                $('#receipt_penalty_amount').val(data.late_fee.toFixed(2));
                                receiptCurrentLateFee = parseFloat(data.late_fee) || 0;

                                // When late fee detected, add it to base amount (remaining + late fee)
                                if (receiptCurrentInvoice && receiptCurrentLateFee > 0) {
                                    const remainingWithLateFee = parseFloat(receiptCurrentInvoice.remaining || 0) + receiptCurrentLateFee;
                                    receiptOriginalBase = remainingWithLateFee;
                                    $('#receipt_base_amount').val(remainingWithLateFee.toFixed(2));
                                }
                            } else {
                                // No late fee
                                $('#r_late_fee_info').hide();
                                $('#receipt_penalty_amount').val('0');
                                receiptCurrentLateFee = 0;
                            }

                            calculateReceiptTotal();
                        })
                        .catch(err => {
                            console.log('Could not calculate late fee:', err);
                            $('#r_late_fee_info').hide();
                            receiptCurrentLateFee = 0;
                        });
                });

                // Base amount change
                $('#receipt_base_amount').on('input', function () {
                    receiptOriginalBase = parseFloat($(this).val()) || 0;
                    calculateReceiptTotal();
                });

                // Right-off change - auto-adjust base amount (same as original form)
                $('#receipt_right_off_amount').on('input', function () {
                    const rightOff = parseFloat($(this).val()) || 0;

                    // If we have an original base amount, reduce it by right-off
                    if (receiptOriginalBase > 0) {
                        const newBase = Math.max(0, receiptOriginalBase - rightOff);
                        $('#receipt_base_amount').val(newBase.toFixed(2));
                    }

                    calculateReceiptTotal();
                });

                // Penalty change
                $('#receipt_penalty_amount').on('input', calculateReceiptTotal);

                $('#quickReceiptForm').on('submit', function (e) {
                    const driverId = $('#receipt_driver_id').val();
                    if (!driverId) {
                        e.preventDefault();
                        alert('Please select a driver');
                        return false;
                    }

                    const baseUrl = $(this).attr('action');
                    const newUrl = baseUrl.replace('/0', '/' + driverId);
                    $(this).attr('action', newUrl);
                });
            });

            let modalPenaltyIndex = 0;
            let modalOriginalBaseAmount = 0; // Track original booking charge amount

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

            function loadModalBookingInfo() {
                const driverId = $('#modal_driver_id').val();
                const carId = $('#modal_car_id').val();
                const invoiceType = $('#modal_invoice_type').val();

                console.log('loadModalBookingInfo called:', { driverId, carId, invoiceType });

                if (invoiceType === 'driver' && driverId) {
                    $.ajax({
                        url: '/admin/drivers/' + driverId + '/invoices/booking-info',
                        method: 'GET',
                        data: { car_id: carId },
                        success: function (response) {
                            console.log('Booking info response:', response);

                            if (response.booking) {
                                // Auto-fill subtotal/amount with booking's charge_amount
                                if (response.booking.charge_amount) {
                                    modalOriginalBaseAmount = parseFloat(response.booking.charge_amount) || 0;
                                    $('#modal_subtotal').val(response.booking.charge_amount);
                                    calculateModalTotal();
                                }

                                // Auto-select car if available
                                if (response.booking.car && response.booking.car.id && !carId) {
                                    $('#modal_car_id').val(response.booking.car.id).trigger('change.select2');
                                }

                                // Auto-set period type based on booking
                                if (response.booking.charge_type) {
                                    $('#modal_period_type').val(response.booking.charge_type);
                                }

                                // Handle mileage limit
                                if (response.booking.weekly_mileage_limit) {
                                    console.log('Setting mileage limit:', response.booking.weekly_mileage_limit);
                                    $('#modal_weeklyMileageRow').show();
                                    $('#modal_mileageLimitInfo').show();
                                    $('#modal_mileageLimitText').text('Weekly Limit: ' + response.booking.weekly_mileage_limit + ' miles');
                                    $('#modal_weekly_mileage').data('limit', response.booking.weekly_mileage_limit);
                                    const currentMileage = parseFloat($('#modal_weekly_mileage').val()) || 0;
                                    if (currentMileage > 0) {
                                        calculateModalMileagePenalty();
                                    }
                                } else {
                                    console.log('No mileage limit in booking');
                                    $('#modal_mileageLimitInfo').hide();
                                    $('#modal_weekly_mileage').data('limit', 0);
                                    calculateModalMileagePenalty();
                                }
                            } else {
                                console.log('No booking found');
                                $('#modal_mileageLimitInfo').hide();
                                $('#modal_weekly_mileage').data('limit', 0);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error loading booking info:', error);
                            $('#modal_mileageLimitInfo').hide();
                            $('#modal_weekly_mileage').data('limit', 0);
                        }
                    });
                } else {
                    $('#modal_mileageLimitInfo').hide();
                    $('#modal_weekly_mileage').data('limit', 0);
                }
            }

            function handleModalMileageInput() {
                const weeklyMileage = parseFloat($('#modal_weekly_mileage').val()) || 0;
                const weeklyLimit = parseFloat($('#modal_weekly_mileage').data('limit')) || 0;
                const invoiceType = $('#modal_invoice_type').val();
                const driverId = $('#modal_driver_id').val();

                if (weeklyMileage > 0 && invoiceType === 'driver' && driverId && weeklyLimit === 0) {
                    loadModalBookingInfo();
                    setTimeout(function () {
                        calculateModalMileagePenalty();
                    }, 500);
                } else {
                    calculateModalMileagePenalty();
                }
            }

            function calculateModalMileagePenalty() {
                const weeklyMileage = parseFloat($('#modal_weekly_mileage').val()) || 0;
                const weeklyLimit = parseFloat($('#modal_weekly_mileage').data('limit')) || 0;

                // Remove previous mileage penalty
                $('#modal_penaltiesContainer .mileage-penalty').remove();

                if (weeklyMileage > 0 && weeklyLimit > 0 && weeklyMileage > weeklyLimit) {
                    const extraMiles = Math.round(weeklyMileage - weeklyLimit);
                    const penaltyAmount = extraMiles * 0.25;

                    $('#modal_mileagePenaltyInfo').show();
                    $('#modal_mileagePenaltyText').text('Extra: ' + extraMiles + ' miles × £0.25 = £' + penaltyAmount.toFixed(2));

                    // Also add as penalty row for record keeping
                    const container = document.getElementById('modal_penaltiesContainer');
                    const penaltyDiv = document.createElement('div');
                    penaltyDiv.className = 'row mb-2 penalty-row mileage-penalty';
                    penaltyDiv.dataset.index = modalPenaltyIndex;

                    penaltyDiv.innerHTML = `
                                                        <div class="col-md-5">
                                                            <input type="number" class="form-control penalty-amount" name="penalties[${modalPenaltyIndex}][amount]" value="${penaltyAmount.toFixed(2)}" min="0" step="0.01" oninput="calculateModalTotal()" required readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input type="text" class="form-control penalty-reason" name="penalties[${modalPenaltyIndex}][reason]" value="Extra Mileage (${extraMiles} miles × £0.25)" maxlength="500" readonly>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button type="button" class="btn btn-sm btn-secondary" disabled><i class="bi bi-lock"></i></button>
                                                        </div>
                                                    `;

                    container.appendChild(penaltyDiv);
                    modalPenaltyIndex++;
                } else if (weeklyMileage > 0 && weeklyLimit > 0 && weeklyMileage <= weeklyLimit) {
                    // Within limit
                    $('#modal_mileagePenaltyInfo').hide();
                } else if (weeklyMileage > 0 && weeklyLimit === 0) {
                    $('#modal_mileagePenaltyInfo').show();
                    $('#modal_mileagePenaltyText').text('Loading booking info...');
                } else {
                    $('#modal_mileagePenaltyInfo').hide();
                }

                calculateModalTotal();
            }

            function calculateModalTotal() {
                const subtotal = parseFloat(document.getElementById('modal_subtotal').value) || 0;
                const discount = parseFloat(document.getElementById('modal_discount').value) || 0;

                let tax = 0;
                const vatCheckbox = document.getElementById('modal_vat_checkbox');
                if (vatCheckbox.checked) {
                    const vatPercentage = parseFloat(document.getElementById('modal_vat_percentage').value) || 0;
                    tax = (subtotal * vatPercentage) / 100;
                    document.getElementById('modal_tax').value = tax.toFixed(2);
                } else {
                    document.getElementById('modal_tax').value = '0';
                }

                let totalPenalties = 0;
                document.querySelectorAll('#modal_penaltiesContainer .penalty-amount').forEach(input => {
                    totalPenalties += parseFloat(input.value) || 0;
                });

                const totalAmount = subtotal + tax + totalPenalties - discount;
                document.getElementById('modal_totalAmountDisplay').textContent = totalAmount.toFixed(2);
                updateModalSummaryTable(subtotal, tax, totalPenalties, discount, totalAmount);
            }

            function updateModalSummaryTable(subtotal, tax, penalties, discount, total) {
                const tbody = document.getElementById('modal_summaryTableBody');
                const card = document.getElementById('modal_invoiceSummaryCard');

                tbody.innerHTML = '';

                if (subtotal > 0) tbody.innerHTML += `<tr><td>Amount</td><td class="text-end">${subtotal.toFixed(2)}</td></tr>`;
                if (tax > 0) tbody.innerHTML += `<tr><td>VAT</td><td class="text-end">${tax.toFixed(2)}</td></tr>`;
                if (penalties > 0) tbody.innerHTML += `<tr><td>Penalties</td><td class="text-end">${penalties.toFixed(2)}</td></tr>`;
                if (discount > 0) tbody.innerHTML += `<tr><td>Discount</td><td class="text-end text-danger">-${discount.toFixed(2)}</td></tr>`;

                card.style.display = tbody.innerHTML.trim() !== '' ? 'block' : 'none';
            }

            $(document).on('shown.bs.modal', '#createInvoiceModal', function () {
                calculateModalTotal();
                const invoiceType = $('#modal_invoice_type').val() || 'driver';
                if (invoiceType === 'driver') {
                    loadModalBookingInfo();
                }
            });
        </script>
    @endpush
@endsection