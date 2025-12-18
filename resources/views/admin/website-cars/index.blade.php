@extends('layouts.app')

@section('title', 'Cars for Websites')
@section('page-title', 'Cars for Websites')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Cars for Websites</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center" style="background-color: var(--card-bg);">
            <h5 class="mb-0">Cars for Websites</h5>
            <a href="{{ route('admin.website-cars.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-2"></i>Add Car
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Filters -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 align-items-center p-3 rounded" style="background-color: var(--sidebar-hover);">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-funnel me-2" style="color: var(--body-text);"></i>
                            <span class="fw-medium me-3" style="color: var(--body-text);">Filters:</span>
                        </div>
                        <select class="form-select form-select-sm" id="websiteFilter" style="width: auto; min-width: 150px;">
                            <option value="">All Websites</option>
                            <option value="arrowcarhire">ArrowCarHire</option>
                            <option value="mottocars">MottoCars</option>
                        </select>
                        <select class="form-select form-select-sm" id="statusFilter" style="width: auto; min-width: 120px;">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFilters">
                            <i class="bi bi-x-circle me-1"></i>Clear
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="websiteCarsTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Image</th>
                            <th>Name</th>
                            <th>Make & Model</th>
                            <th>Year(s)</th>
                            <th>Color</th>
                            <th>Seats</th>
                            <th>Fuel</th>
                            <th>Weekly Price</th>
                            <th>Websites</th>
                            <th>Status</th>
                            <th style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($websiteCars as $car)
                            <tr data-website="{{ implode(',', $car->websites ?? []) }}" data-status="{{ $car->is_active ? 'active' : 'inactive' }}">
                                <td>
                                    @if($car->image)
                                        <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" 
                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-car-front text-white"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-medium">{{ $car->name }}</span>
                                </td>
                                <td>{{ $car->make_model }}</td>
                                <td>
                                    @if($car->years && count($car->years) > 0)
                                        <span class="badge bg-info">{{ implode(', ', $car->years) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $car->color ?? '-' }}</td>
                                <td>{{ $car->seating_capacity ?? '-' }}</td>
                                <td>
                                    @if($car->fuel_type)
                                        <span class="badge bg-secondary">{{ ucfirst($car->fuel_type) }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($car->weekly_price)
                                        <span class="fw-medium text-success">£{{ number_format($car->weekly_price, 2) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @foreach($car->websites ?? [] as $website)
                                        <span class="badge {{ $website == 'arrowcarhire' ? 'bg-primary' : 'bg-warning text-dark' }}">
                                            {{ ucfirst($website) }}
                                        </span>
                                    @endforeach
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input status-toggle" type="checkbox" 
                                               data-id="{{ $car->id }}" {{ $car->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.website-cars.edit', $car) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.website-cars.destroy', $car) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4">
                                    <i class="bi bi-globe fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-0">No website cars found. Add your first car for websites.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#websiteCarsTable').DataTable({
        pageLength: 15,
        order: [[1, 'asc']],
        columnDefs: [
            { orderable: false, targets: [0, -1] }
        ],
        language: {
            search: "",
            searchPlaceholder: "Search cars..."
        }
    });

    // Website filter
    $('#websiteFilter').on('change', function() {
        applyFilters();
    });

    // Status filter
    $('#statusFilter').on('change', function() {
        applyFilters();
    });

    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#websiteFilter').val('');
        $('#statusFilter').val('');
        $('#websiteCarsTable tbody tr').show();
    });

    function applyFilters() {
        var websiteVal = $('#websiteFilter').val();
        var statusVal = $('#statusFilter').val();

        $('#websiteCarsTable tbody tr').each(function() {
            var row = $(this);
            var show = true;

            if (websiteVal) {
                var rowWebsites = row.data('website') || '';
                if (rowWebsites.indexOf(websiteVal) === -1) {
                    show = false;
                }
            }

            if (show && statusVal) {
                var rowStatus = row.data('status');
                if (rowStatus !== statusVal) {
                    show = false;
                }
            }

            row.toggle(show);
        });
    }

    // Status toggle
    $(document).on('change', '.status-toggle', function() {
        var carId = $(this).data('id');
        var toggle = $(this);

        $.ajax({
            url: '/admin/website-cars/' + carId + '/toggle-status',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update data attribute
                    toggle.closest('tr').data('status', response.is_active ? 'active' : 'inactive');
                }
            },
            error: function() {
                toggle.prop('checked', !toggle.prop('checked'));
                alert('Failed to update status');
            }
        });
    });
});
</script>
@endpush
@endsection
