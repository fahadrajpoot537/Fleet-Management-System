@extends('layouts.app')

@section('title', 'Car Details')
@section('page-title', 'Car Details')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Cars</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">{{ $car->make_model }}</li>
@endsection

@push('styles')
<style>
    .car-detail-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Hero Section */
    .car-hero {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 1.5rem;
        border: 1px solid var(--card-border);
    }

    .car-hero-content {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 0;
    }

    .car-gallery {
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

    /* Car Info Panel */
    .car-info-panel {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        background: var(--card-bg);
        border-left: 1px solid var(--card-border);
    }

    .car-title-section {
        margin-bottom: 1.25rem;
    }

    .car-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--body-text);
        margin-bottom: 0.5rem;
    }

    .car-reg {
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

    .status-badge.available {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }

    .status-badge.rented {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }

    .status-badge.repair {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
    }

    .status-badge.sold {
        background: rgba(107, 114, 128, 0.12);
        color: #6b7280;
    }

    .car-quick-info {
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

    .info-value .badge {
        font-size: 0.75rem;
        padding: 0.35rem 0.65rem;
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

    .detail-card-icon.red {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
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
        grid-template-columns: repeat(3, 1fr);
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

    .fin-stat-label {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .profit-loss-display {
        text-align: center;
        padding: 1.25rem;
        border-radius: 12px;
        margin-top: 0.5rem;
    }

    .profit-loss-display.profit {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .profit-loss-display.loss {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .profit-loss-value {
        font-size: 1.75rem;
        font-weight: 700;
    }

    .profit-loss-label {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    /* Video Section */
    .video-section {
        background: var(--card-bg);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--card-border);
        margin-bottom: 1.5rem;
    }

    .video-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--card-border);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .video-header i {
        color: #42a173;
    }

    .video-container video {
        width: 100%;
        max-height: 400px;
        display: block;
    }

    /* Notes Section */
    .notes-section {
        background: var(--body-bg);
        border-radius: 10px;
        padding: 1rem;
        margin-top: 1rem;
    }

    .notes-section p {
        margin: 0;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .car-hero-content {
            grid-template-columns: 1fr 350px;
        }

        .details-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .car-hero-content {
            grid-template-columns: 1fr;
        }

        .car-info-panel {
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
<div class="car-detail-container">
    <!-- Hero Section with Image and Info -->
    <div class="car-hero">
        <div class="car-hero-content">
            <!-- Car Gallery -->
            <div class="car-gallery">
                @if($car->images->count() > 0)
                    <div class="main-image-container">
                        <img id="mainImage" src="{{ asset('storage/' . $car->images->first()->image_path) }}" alt="{{ $car->make_model }}">
                    </div>
                    @if($car->images->count() > 1)
                        <div class="thumbnail-strip">
                            @foreach($car->images as $index => $image)
                                <img src="{{ asset('storage/' . $image->image_path) }}" 
                                     alt="Thumbnail {{ $index + 1 }}" 
                                     class="thumb-img {{ $index === 0 ? 'active' : '' }}"
                                     onclick="changeMainImage(this, '{{ asset('storage/' . $image->image_path) }}')">
                            @endforeach
                        </div>
                    @endif
                @elseif($car->image)
                    <div class="main-image-container">
                        <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make_model }}">
                    </div>
                @else
                    <div class="no-image-placeholder">
                        <i class="bi bi-car-front"></i>
                        <span style="color: #64748b;">No image available</span>
                    </div>
                @endif
            </div>

            <!-- Car Info Panel -->
            <div class="car-info-panel">
                <div class="car-title-section">
                    <h1 class="car-title">{{ $car->make_model }}</h1>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="car-reg">
                            <i class="bi bi-upc"></i>
                            {{ $car->registration_number }}
                        </span>
                        <span class="status-badge {{ $car->status }}">
                            <i class="bi bi-circle-fill" style="font-size: 6px;"></i>
                            {{ ucfirst($car->status) }}
                        </span>
                    </div>
                </div>

                <div class="car-quick-info">
                    <div class="info-item">
                        <span class="info-label">Year</span>
                        <span class="info-value">{{ $car->manufacturing_year ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Color</span>
                        <span class="info-value">{{ $car->color ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Fuel Type</span>
                        <span class="info-value">
                            <span class="badge bg-info">{{ ucfirst($car->fuel_type) }}</span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Seats</span>
                        <span class="info-value">{{ $car->seating_capacity }} Seats</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Plate</span>
                        <span class="info-value">{{ $car->plate ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">VIN</span>
                        <span class="info-value" style="font-size: 0.8rem;">{{ Str::limit($car->vin, 12) ?? 'N/A' }}</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    @if($car->status == 'available' && !$car->activeBooking)
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.create', ['car_id' => $car->id]) : (auth()->user()->isManager() ? route('manager.bookings.create', ['car_id' => $car->id]) : route('employee.bookings.create', ['car_id' => $car->id])) }}" 
                           class="action-btn primary">
                            <i class="bi bi-person-plus"></i> Assign to Driver
                        </a>
                    @elseif($car->activeBooking && $car->activeBooking->status == 'active')
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.bookings.swap-for-repair', $car->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.swap-for-repair', $car->activeBooking->id) : route('employee.bookings.swap-for-repair', $car->activeBooking->id)) }}" 
                           class="action-btn warning">
                            <i class="bi bi-arrow-repeat"></i> Swap for Repair
                        </a>
                        <button type="button" class="action-btn primary" data-bs-toggle="modal" data-bs-target="#completeBookingModal">
                            <i class="bi bi-check-circle"></i> Return Car
                        </button>
                    @endif
                    
                    <div class="action-btn-row">
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.edit', $car->id) : (auth()->user()->isManager() ? route('manager.cars.edit', $car->id) : route('employee.cars.edit', $car->id)) }}" 
                           class="action-btn outline">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.expenses.index', $car->id) : (auth()->user()->isManager() ? route('manager.cars.expenses.index', $car->id) : route('employee.cars.expenses.index', $car->id)) }}" 
                           class="action-btn outline">
                            <i class="bi bi-cash-stack"></i> Expenses
                        </a>
                    </div>
                    
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" 
                       class="action-btn outline">
                        <i class="bi bi-arrow-left"></i> Back to Cars
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Section -->
    @if($car->video)
        <div class="video-section">
            <div class="video-header">
                <i class="bi bi-play-circle-fill"></i>
                <h6 class="mb-0">Car Video</h6>
            </div>
            <div class="video-container">
                <video controls>
                    <source src="{{ asset('storage/' . $car->video) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    @endif

    <!-- Details Grid -->
    <div class="details-grid">
        <!-- Vehicle Details -->
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon green">
                    <i class="bi bi-car-front"></i>
                </div>
                <h5 class="detail-card-title">Vehicle Details</h5>
            </div>
            <div class="detail-list">
                <div class="detail-row">
                    <span class="detail-row-label">Registration</span>
                    <span class="detail-row-value">{{ $car->registration_number }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Plate Number</span>
                    <span class="detail-row-value">{{ $car->plate ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">VIN</span>
                    <span class="detail-row-value" style="font-size: 0.8rem;">{{ $car->vin ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Chassis</span>
                    <span class="detail-row-value" style="font-size: 0.8rem;">{{ $car->chassis_number ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Year</span>
                    <span class="detail-row-value">{{ $car->manufacturing_year ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- Documents & Expiry -->
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon blue">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <h5 class="detail-card-title">Documents & Expiry</h5>
            </div>
            <div class="detail-list">
                <div class="detail-row">
                    <span class="detail-row-label">MOT Expiry</span>
                    <span class="detail-row-value">
                        @if($car->mot)
                            @if($car->mot->isPast())
                                <span class="text-danger">{{ $car->mot->format('M d, Y') }}</span>
                            @elseif($car->mot->diffInDays(now()) <= 30)
                                <span class="text-warning">{{ $car->mot->format('M d, Y') }}</span>
                            @else
                                {{ $car->mot->format('M d, Y') }}
                            @endif
                        @else
                            N/A
                        @endif
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">PHV Expiry</span>
                    <span class="detail-row-value">
                        @if($car->phv)
                            @if($car->phv->isPast())
                                <span class="text-danger">{{ $car->phv->format('M d, Y') }}</span>
                            @elseif($car->phv->diffInDays(now()) <= 30)
                                <span class="text-warning">{{ $car->phv->format('M d, Y') }}</span>
                            @else
                                {{ $car->phv->format('M d, Y') }}
                            @endif
                        @else
                            N/A
                        @endif
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Road Tax</span>
                    <span class="detail-row-value">
                        @if($car->road_tax)
                            @if($car->road_tax->isPast())
                                <span class="text-danger">{{ $car->road_tax->format('M d, Y') }}</span>
                            @elseif($car->road_tax->diffInDays(now()) <= 30)
                                <span class="text-warning">{{ $car->road_tax->format('M d, Y') }}</span>
                            @else
                                {{ $car->road_tax->format('M d, Y') }}
                            @endif
                        @else
                            N/A
                        @endif
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Total Images</span>
                    <span class="detail-row-value">{{ $car->images->count() > 0 ? $car->images->count() : ($car->image ? 1 : 0) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Has Video</span>
                    <span class="detail-row-value">
                        @if($car->video)
                            <i class="bi bi-check-circle-fill text-success"></i> Yes
                        @else
                            <i class="bi bi-x-circle text-muted"></i> No
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-icon purple">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h5 class="detail-card-title">Financial Summary</h5>
            </div>
            @php
                $revenue = $car->getTotalRevenue();
                $repairExpenses = $car->getTotalRepairExpenses();
                $taxExpenses = $car->getTotalTaxExpenses();
                $totalExpenses = $car->getTotalExpenses();
                $profitLoss = $revenue - $totalExpenses;
            @endphp
            <div class="financial-highlight">
                <div class="fin-stat">
                    <div class="fin-stat-value success">£{{ number_format($revenue, 0) }}</div>
                    <div class="fin-stat-label">Revenue</div>
                </div>
                <div class="fin-stat">
                    <div class="fin-stat-value danger">£{{ number_format($totalExpenses, 0) }}</div>
                    <div class="fin-stat-label">Expenses</div>
                </div>
                <div class="fin-stat">
                    <div class="fin-stat-value danger">£{{ number_format($repairExpenses, 0) }}</div>
                    <div class="fin-stat-label">Repairs</div>
                </div>
            </div>
            <div class="profit-loss-display {{ $profitLoss >= 0 ? 'profit' : 'loss' }}">
                <div class="profit-loss-value" style="color: {{ $profitLoss >= 0 ? '#10b981' : '#ef4444' }};">
                    {{ $profitLoss >= 0 ? '+' : '' }}£{{ number_format($profitLoss, 0) }}
                </div>
                <div class="profit-loss-label">{{ $profitLoss >= 0 ? 'Net Profit' : 'Net Loss' }}</div>
            </div>
        </div>
    </div>

    <!-- Notes Section (if exists) -->
    @if($car->notes)
        <div class="detail-card" style="margin-bottom: 1.5rem;">
            <div class="detail-card-header">
                <div class="detail-card-icon orange">
                    <i class="bi bi-sticky"></i>
                </div>
                <h5 class="detail-card-title">Notes</h5>
            </div>
            <div class="notes-section">
                <p>{{ $car->notes }}</p>
            </div>
        </div>
    @endif

    <!-- Status Reason (if in repair) -->
    @if($car->status == 'repair' && $car->status_reason)
        <div class="detail-card" style="margin-bottom: 1.5rem; border-color: rgba(239, 68, 68, 0.3);">
            <div class="detail-card-header">
                <div class="detail-card-icon red">
                    <i class="bi bi-tools"></i>
                </div>
                <h5 class="detail-card-title">Repair Reason</h5>
            </div>
            <div class="notes-section" style="background: rgba(239, 68, 68, 0.05);">
                <p style="color: #ef4444;">{{ $car->status_reason }}</p>
            </div>
        </div>
    @endif

    <!-- Active Booking Info (if rented) -->
    @if($car->activeBooking)
        <div class="detail-card" style="margin-bottom: 1.5rem; border-color: rgba(245, 158, 11, 0.3);">
            <div class="detail-card-header">
                <div class="detail-card-icon orange">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h5 class="detail-card-title">Current Booking</h5>
            </div>
            <div class="detail-list">
                <div class="detail-row">
                    <span class="detail-row-label">Booking Number</span>
                    <span class="detail-row-value">{{ $car->activeBooking->booking_number }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Driver</span>
                    <span class="detail-row-value">{{ $car->activeBooking->driver->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Start Date</span>
                    <span class="detail-row-value">{{ $car->activeBooking->start_date->format('M d, Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Status</span>
                    <span class="detail-row-value">
                        <span class="badge bg-warning">{{ ucfirst($car->activeBooking->status) }}</span>
                    </span>
                </div>
            </div>
        </div>
    @endif
</div>

@if($car->activeBooking && $car->activeBooking->status == 'active')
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
            <form action="{{ auth()->user()->isAdmin() ? route('admin.bookings.complete', $car->activeBooking->id) : (auth()->user()->isManager() ? route('manager.bookings.complete', $car->activeBooking->id) : route('employee.bookings.complete', $car->activeBooking->id)) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-start gap-3">
                        <i class="bi bi-info-circle-fill fs-4"></i>
                        <div>
                            <strong>Driver:</strong> {{ $car->activeBooking->driver->name }}<br>
                            <strong>Booking:</strong> {{ $car->activeBooking->booking_number }}<br>
                            <strong>Started:</strong> {{ $car->activeBooking->start_date->format('M d, Y') }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ old('end_date', date('Y-m-d')) }}"
                               min="{{ $car->activeBooking->start_date->format('Y-m-d') }}"
                               required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Return date must be on or after {{ $car->activeBooking->start_date->format('M d, Y') }}</small>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" 
                                  name="notes" 
                                  rows="3"
                                  placeholder="Any notes about the car return...">{{ old('notes', $car->activeBooking->notes) }}</textarea>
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
