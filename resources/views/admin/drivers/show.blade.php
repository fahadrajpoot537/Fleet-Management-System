@extends('layouts.app')

@section('title', 'Driver Details')
@section('page-title', 'Driver Details')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">{{ $driver->name }}</li>
@endsection

@push('styles')
<style>
    .driver-detail-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Hero Section */
    .driver-hero {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 1.5rem;
        border: 1px solid var(--card-border);
    }

    .driver-hero-content {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 0;
    }

    .driver-gallery {
        position: relative;
    }

    .main-image-container {
        height: 420px;
        overflow: hidden;
        background: var(--body-bg);
    }

    .main-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .thumbnail-strip {
        display: flex;
        gap: 0.5rem;
        padding: 1rem;
        background: var(--card-bg);
        border-top: 1px solid var(--card-border);
        overflow-x: auto;
    }

    .thumbnail-strip::-webkit-scrollbar {
        height: 4px;
    }

    .thumbnail-strip::-webkit-scrollbar-thumb {
        background: var(--sidebar-border);
        border-radius: 2px;
    }

    .thumb-img {
        width: 70px;
        height: 70px;
        border-radius: 10px;
        object-fit: cover;
        cursor: pointer;
        border: 3px solid transparent;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .thumb-img:hover,
    .thumb-img.active {
        border-color: #42a173;
        transform: scale(1.05);
    }

    .no-image-placeholder {
        height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--body-bg);
        flex-direction: column;
        gap: 1rem;
    }

    .no-image-placeholder i {
        font-size: 5rem;
        color: var(--body-text);
        opacity: 0.2;
    }

    /* Driver Info Panel */
    .driver-info-panel {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        background: var(--card-bg);
        border-left: 1px solid var(--card-border);
    }

    .driver-title-section {
        margin-bottom: 1.25rem;
    }

    .driver-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--body-text);
        margin-bottom: 0.5rem;
    }

    .driver-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #42a173 0%, #2d7555 100%);
        color: #fff;
        padding: 0.4rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.4rem 0.85rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-badge.has-booking {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }

    .status-badge.available {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }

    .driver-quick-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid var(--card-border);
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .info-item.full-width {
        grid-column: span 2;
    }

    .info-label {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }

    .info-value {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--body-text);
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-top: auto;
    }

    .action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .action-btn.primary {
        background: linear-gradient(135deg, #42a173 0%, #2d7555 100%);
        color: #fff;
    }

    .action-btn.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(66, 161, 115, 0.3);
        color: #fff;
    }

    .action-btn.warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #fff;
    }

    .action-btn.warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        color: #fff;
    }

    .action-btn.outline {
        background: transparent;
        border: 1px solid var(--card-border);
        color: var(--body-text);
    }

    .action-btn.outline:hover {
        border-color: #42a173;
        color: #42a173;
    }

    .action-btn-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    /* Details Grid */
    .details-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .detail-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--card-border);
    }

    .detail-card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--card-border);
    }

    .detail-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .detail-card-icon.green {
        background: rgba(66, 161, 115, 0.12);
        color: #42a173;
    }

    .detail-card-icon.blue {
        background: rgba(59, 130, 246, 0.12);
        color: #3b82f6;
    }

    .detail-card-icon.purple {
        background: rgba(139, 92, 246, 0.12);
        color: #8b5cf6;
    }

    .detail-card-icon.orange {
        background: rgba(249, 115, 22, 0.12);
        color: #f97316;
    }

    .detail-card-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--body-text);
        margin: 0;
    }

    .detail-list {
        display: flex;
        flex-direction: column;
        gap: 0.875rem;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .detail-row-label {
        font-size: 0.875rem;
        color: #64748b;
    }

    .detail-row-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--body-text);
    }

    /* Financial Card */
    .financial-highlight {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .fin-stat {
        text-align: center;
        padding: 1rem;
        border-radius: 12px;
        background: var(--body-bg);
    }

    .fin-stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .fin-stat-value.success {
        color: #10b981;
    }

    .fin-stat-value.danger {
        color: #ef4444;
    }

    .fin-stat-value.warning {
        color: #f59e0b;
    }

    .fin-stat-label {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .balance-display {
        text-align: center;
        padding: 1.25rem;
        border-radius: 12px;
        margin-top: 0.5rem;
    }

    .balance-display.positive {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .balance-display.zero {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .balance-value {
        font-size: 1.75rem;
        font-weight: 700;
    }

    .balance-label {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    /* Quick Links */
    .quick-links {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1rem;
        background: var(--body-bg);
        border-radius: 10px;
        text-decoration: none;
        color: var(--body-text);
        transition: all 0.2s ease;
    }

    .quick-link:hover {
        background: linear-gradient(135deg, #42a173 0%, #2d7555 100%);
        color: #fff;
        transform: translateX(5px);
    }

    .quick-link i {
        font-size: 1.1rem;
    }

    /* Booking Info Card */
    .booking-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid rgba(245, 158, 11, 0.3);
        margin-bottom: 1.5rem;
    }

    .booking-card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--card-border);
    }

    .booking-car-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--body-bg);
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .booking-car-img {
        width: 80px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        background: var(--sidebar-hover);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .driver-hero-content {
            grid-template-columns: 1fr 350px;
        }

        .details-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .driver-hero-content {
            grid-template-columns: 1fr;
        }

        .driver-info-panel {
            border-left: none;
            border-top: 1px solid var(--card-border);
        }

        .main-image-container {
            height: 350px;
        }

        .details-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 768px) {
        .details-grid {
            grid-template-columns: 1fr;
        }

        .financial-highlight {
            grid-template-columns: 1fr;
        }

        .action-btn-row {
            grid-template-columns: 1fr;
        }

        .main-image-container {
            height: 280px;
        }
    }
</style>
@endpush

@section('content')
<div class="driver-detail-container">
    <!-- Hero Section with Image and Info -->
    <div class="driver-hero">
        <div class="driver-hero-content">
            <!-- Driver Documents Gallery -->
            <div class="driver-gallery">
                @if($driver->images->count() > 0)
                    <div class="main-image-container">
                        <img id="mainImage" src="{{ asset('storage/' . $driver->images->first()->image_path) }}" alt="{{ $driver->name }}">
                    </div>
                    @if($driver->images->count() > 1)
                        <div class="thumbnail-strip">
                            @foreach($driver->images as $index => $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}" 
                                     alt="Document {{ $index + 1 }}" 
                                     class="thumb-img {{ $index === 0 ? 'active' : '' }}"
                                     onclick="changeMainImage(this, '{{ asset('storage/' . $image->image_path) }}')">
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="no-image-placeholder">
                        <i class="bi bi-person-badge"></i>
                        <span style="color: #64748b;">No documents uploaded</span>
                    </div>
                @endif
            </div>

            <!-- Driver Info Panel -->
            <div class="driver-info-panel">
                <div class="driver-title-section">
                    <h1 class="driver-title">{{ $driver->name }}</h1>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="driver-badge">
                            <i class="bi bi-person-badge"></i>
                            Driver
                        </span>
                        <span class="status-badge {{ $driver->activeBooking ? 'has-booking' : 'available' }}">
                            <i class="bi bi-circle-fill" style="font-size: 6px;"></i>
                            {{ $driver->activeBooking ? 'Has Active Booking' : 'Available' }}
                        </span>
                    </div>
                </div>

                <div class="driver-quick-info">
                    <div class="info-item full-width">
                        <span class="info-label">Phone Number</span>
                        <span class="info-value">{{ $driver->phone }}</span>
                    </div>
                    <div class="info-item full-width">
                        <span class="info-label">Email Address</span>
                        <span class="info-value" style="font-size: 0.85rem;">{{ $driver->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Insurance #</span>
                        <span class="info-value" style="font-size: 0.85rem;">{{ $driver->insurance_number ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Documents</span>
                        <span class="info-value">{{ $driver->images->count() }} files</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    @if(!$driver->activeBooking)
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create', ['driver_id' => $driver->id]) : (auth()->user()->isManager() ? route('manager.bookings.create', ['driver_id' => $driver->id]) : route('employee.bookings.create', ['driver_id' => $driver->id])) }}" 
                           class="action-btn primary">
                            <i class="bi bi-car-front"></i> Assign Car
                        </a>
                    @else
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.swap-for-repair', $driver->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.swap-for-repair', $driver->activeBooking->id) : route('employee.bookings.swap-for-repair', $driver->activeBooking->id)) }}" 
                           class="action-btn warning">
                            <i class="bi bi-arrow-repeat"></i> Swap for Repair
                        </a>
                        <button type="button" class="action-btn primary" data-bs-toggle="modal" data-bs-target="#completeBookingModal">
                            <i class="bi bi-check-circle"></i> Return Car
                        </button>
                    @endif
                    
                    <div class="action-btn-row">
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.edit', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.edit', $driver->id) : route('employee.drivers.edit', $driver->id)) }}" 
                           class="action-btn outline">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.invoices.create', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.invoices.create', $driver->id) : route('employee.drivers.invoices.create', $driver->id)) }}" 
                           class="action-btn outline">
                            <i class="bi bi-receipt"></i> Invoice
                        </a>
                    </div>
                    
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" 
                       class="action-btn outline">
                        <i class="bi bi-arrow-left"></i> Back to Drivers
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Booking Section -->
    @if($driver->activeBooking)
        <div class="booking-card">
            <div class="booking-card-header">
                <div class="detail-card-icon orange">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <h5 class="detail-card-title">Active Booking</h5>
                    <small class="text-muted">{{ $driver->activeBooking->booking_number }}</small>
                </div>
            </div>
            <div class="booking-car-info">
                @if($driver->activeBooking->car->images->count() > 0)
                    <img src="{{ asset('storage/' . $driver->activeBooking->car->images->first()->image_path) }}" alt="Car" class="booking-car-img">
                @else
                    <div class="booking-car-img d-flex align-items-center justify-content-center">
                        <i class="bi bi-car-front" style="font-size: 1.5rem; color: #64748b;"></i>
                    </div>
                @endif
                <div>
                    <div class="fw-bold">{{ $driver->activeBooking->car->make_model }}</div>
                    <div class="text-muted" style="font-size: 0.85rem;">{{ $driver->activeBooking->car->registration_number }}</div>
                </div>
            </div>
            <div class="detail-list">
                <div class="detail-row">
                    <span class="detail-row-label">Start Date</span>
                    <span class="detail-row-value">{{ $driver->activeBooking->start_date->format('M d, Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Charge Type</span>
                    <span class="detail-row-value">
                        <span class="badge bg-info">{{ ucfirst($driver->activeBooking->charge_type) }}</span>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Charge Amount</span>
                    <span class="detail-row-value">£{{ number_format($driver->activeBooking->charge_amount, 0) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Security Deposit</span>
                    <span class="detail-row-value">£{{ number_format($driver->activeBooking->security_deposit, 0) }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Details Grid -->
    <div class="details-grid">
        <!-- Financial Summary -->
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon purple">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h5 class="detail-card-title">Financial Summary</h5>
            </div>
            @php
                $totalInvoice = $driver->getAllInvoicesTotal();
                $paidBalance = $driver->getTotalPaidAmount();
                $remainingBalance = $driver->getRemainingBalance();
                $totalPenalty = $driver->getTotalPenaltyAmount();
            @endphp
            <div class="financial-highlight">
                <div class="fin-stat">
                    <div class="fin-stat-value" style="color: var(--body-text);">£{{ number_format($totalInvoice, 0) }}</div>
                    <div class="fin-stat-label">Total Invoice</div>
                </div>
                <div class="fin-stat">
                    <div class="fin-stat-value success">£{{ number_format($paidBalance, 0) }}</div>
                    <div class="fin-stat-label">Paid</div>
                </div>
                <div class="fin-stat">
                    <div class="fin-stat-value danger">£{{ number_format($remainingBalance, 0) }}</div>
                    <div class="fin-stat-label">Remaining</div>
                </div>
                <div class="fin-stat">
                    <div class="fin-stat-value warning">£{{ number_format($totalPenalty, 0) }}</div>
                    <div class="fin-stat-label">Penalty</div>
                </div>
            </div>
            <div class="balance-display {{ $remainingBalance > 0 ? 'positive' : 'zero' }}">
                <div class="balance-value" style="color: {{ $remainingBalance > 0 ? '#ef4444' : '#10b981' }};">
                    £{{ number_format($remainingBalance, 0) }}
                </div>
                <div class="balance-label">{{ $remainingBalance > 0 ? 'Amount Due' : 'All Paid' }}</div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon blue">
                    <i class="bi bi-link-45deg"></i>
                </div>
                <h5 class="detail-card-title">Quick Links</h5>
            </div>
            <div class="quick-links">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.ledger.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.ledger.index', $driver->id) : route('employee.drivers.ledger.index', $driver->id)) }}" class="quick-link">
                    <i class="bi bi-journal-text"></i>
                    <span>Ledger & Invoices</span>
                </a>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.index', $driver->id) : route('employee.drivers.payments.index', $driver->id)) }}" class="quick-link">
                    <i class="bi bi-credit-card"></i>
                    <span>Payment Receipts</span>
                </a>
                @if($driver->activeBooking)
                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.reports.index', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.reports.index', $driver->id) : route('employee.drivers.reports.index', $driver->id)) }}" class="quick-link">
                    <i class="bi bi-speedometer2"></i>
                    <span>Mileage Reports</span>
                </a>
                @endif
                <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.payments.create', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.payments.create', $driver->id) : route('employee.drivers.payments.create', $driver->id)) }}" class="quick-link">
                    <i class="bi bi-plus-circle"></i>
                    <span>Create Receipt</span>
                </a>
            </div>
        </div>

        <!-- Driver Details -->
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon green">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h5 class="detail-card-title">Driver Details</h5>
            </div>
            <div class="detail-list">
                <div class="detail-row">
                    <span class="detail-row-label">Full Name</span>
                    <span class="detail-row-value">{{ $driver->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Phone</span>
                    <span class="detail-row-value">{{ $driver->phone }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Email</span>
                    <span class="detail-row-value" style="font-size: 0.8rem;">{{ $driver->email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Insurance #</span>
                    <span class="detail-row-value">{{ $driver->insurance_number ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Documents</span>
                    <span class="detail-row-value">{{ $driver->images->count() }} files</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Registered</span>
                    <span class="detail-row-value">{{ $driver->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@if($driver->activeBooking)
<!-- Complete Booking Modal -->
<div class="modal fade" id="completeBookingModal" tabindex="-1" aria-labelledby="completeBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="completeBookingModalLabel">
                    <i class="bi bi-check-circle me-2"></i>Return Car / Complete Booking
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ auth()->user()->isAdmin() ? route('admin.bookings.complete', $driver->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.complete', $driver->activeBooking->id) : route('employee.bookings.complete', $driver->activeBooking->id)) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-start gap-3">
                        <i class="bi bi-info-circle-fill fs-4"></i>
                        <div>
                            <strong>Car:</strong> {{ $driver->activeBooking->car->make_model }}<br>
                            <strong>Booking:</strong> {{ $driver->activeBooking->booking_number }}<br>
                            <strong>Started:</strong> {{ $driver->activeBooking->start_date->format('M d, Y') }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ old('end_date', date('Y-m-d')) }}"
                               min="{{ $driver->activeBooking->start_date->format('Y-m-d') }}"
                               required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Return date must be on or after {{ $driver->activeBooking->start_date->format('M d, Y') }}</small>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3"
                                  placeholder="Any notes about the car return...">{{ old('notes', $driver->activeBooking->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>Complete & Return
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function changeMainImage(thumbnail, imageSrc) {
        document.getElementById('mainImage').src = imageSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.thumb-img').forEach(function(img) {
            img.classList.remove('active');
        });
        thumbnail.classList.add('active');
    }
</script>
@endpush
