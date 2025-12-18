@extends('layouts.app')

@section('title', 'Edit Car for Website')
@section('page-title', 'Edit Car for Website')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.website-cars.index') }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Cars for Websites</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Car</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Car for Website</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.website-cars.update', $websiteCar) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Display Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $websiteCar->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="make_model" class="form-label">Make & Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('make_model') is-invalid @enderror" 
                                       id="make_model" name="make_model" value="{{ old('make_model', $websiteCar->make_model) }}" required>
                                @error('make_model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Year(s)</label>
                                <div class="d-flex flex-wrap gap-2" id="yearsContainer">
                                    @php
                                        $years = old('years', $websiteCar->years ?? []);
                                        if (empty($years)) $years = [''];
                                    @endphp
                                    @foreach($years as $index => $year)
                                        <select class="form-select" name="years[]" style="width: auto; min-width: 100px;">
                                            <option value="">Year</option>
                                            @for($y = date('Y') + 1; $y >= 2000; $y--)
                                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                            @endfor
                                        </select>
                                    @endforeach
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="addYear">
                                        <i class="bi bi-plus"></i> Add Year
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="color" class="form-label">Color</label>
                                <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                       id="color" name="color" value="{{ old('color', $websiteCar->color) }}">
                                @error('color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="seating_capacity" class="form-label">Seating Capacity</label>
                                <input type="number" class="form-control @error('seating_capacity') is-invalid @enderror" 
                                       id="seating_capacity" name="seating_capacity" 
                                       value="{{ old('seating_capacity', $websiteCar->seating_capacity) }}" min="1" max="50">
                                @error('seating_capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                <select class="form-select @error('fuel_type') is-invalid @enderror" id="fuel_type" name="fuel_type">
                                    <option value="">Select Fuel Type</option>
                                    <option value="petrol" {{ old('fuel_type', $websiteCar->fuel_type) == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                    <option value="diesel" {{ old('fuel_type', $websiteCar->fuel_type) == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="electric" {{ old('fuel_type', $websiteCar->fuel_type) == 'electric' ? 'selected' : '' }}>Electric</option>
                                    <option value="hybrid" {{ old('fuel_type', $websiteCar->fuel_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                                @error('fuel_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="weekly_price" class="form-label">Weekly Price (£) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('weekly_price') is-invalid @enderror" 
                                       id="weekly_price" name="weekly_price" 
                                       value="{{ old('weekly_price', $websiteCar->weekly_price) }}" step="0.01" min="0" required>
                                @error('weekly_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="websites" class="form-label">Website(s) <span class="text-danger">*</span></label>
                                @php
                                    $selectedWebsites = old('websites', $websiteCar->websites ?? []);
                                @endphp
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="websites[]" value="arrowcarhire" 
                                               id="website_arrow" {{ in_array('arrowcarhire', $selectedWebsites) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="website_arrow">
                                            <span class="badge bg-primary">ArrowCarHire</span>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="websites[]" value="mottocars" 
                                               id="website_motto" {{ in_array('mottocars', $selectedWebsites) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="website_motto">
                                            <span class="badge bg-warning text-dark">MottoCars</span>
                                        </label>
                                    </div>
                                </div>
                                @error('websites')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                       id="sort_order" name="sort_order" value="{{ old('sort_order', $websiteCar->sort_order) }}" min="0">
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label">Main Image</label>
                                @if($websiteCar->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $websiteCar->image) }}" class="rounded" 
                                             style="max-width: 200px;">
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="gallery" class="form-label">Gallery Images</label>
                                @if($websiteCar->gallery && count($websiteCar->gallery) > 0)
                                    <div class="mb-2 d-flex flex-wrap gap-2">
                                        @foreach($websiteCar->gallery as $image)
                                            <div class="position-relative gallery-item">
                                                <img src="{{ asset('storage/' . $image) }}" class="rounded" 
                                                     style="width: 80px; height: 80px; object-fit: cover;">
                                                <button type="button" class="btn btn-danger btn-sm position-absolute delete-gallery" 
                                                        style="top: -5px; right: -5px; padding: 0 5px; font-size: 10px;"
                                                        data-image="{{ $image }}">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('gallery') is-invalid @enderror" 
                                       id="gallery" name="gallery[]" accept="image/*" multiple>
                                <small class="text-muted">Add more images to gallery</small>
                                @error('gallery')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $websiteCar->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="features" class="form-label">Features</label>
                            <textarea class="form-control @error('features') is-invalid @enderror" 
                                      id="features" name="features" rows="2">{{ old('features', $websiteCar->features) }}</textarea>
                            <small class="text-muted">Comma separated list of features</small>
                            @error('features')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                       value="1" {{ old('is_active', $websiteCar->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active (Show on website)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Car</button>
                            <a href="{{ route('admin.website-cars.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add more year fields
    document.getElementById('addYear').addEventListener('click', function() {
        var container = document.getElementById('yearsContainer');
        var select = document.createElement('select');
        select.className = 'form-select';
        select.name = 'years[]';
        select.style.width = 'auto';
        select.style.minWidth = '100px';
        
        var options = '<option value="">Year</option>';
        for (var y = {{ date('Y') + 1 }}; y >= 2000; y--) {
            options += '<option value="' + y + '">' + y + '</option>';
        }
        select.innerHTML = options;
        
        container.insertBefore(select, this);
    });

    // Delete gallery image
    document.querySelectorAll('.delete-gallery').forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (confirm('Delete this image?')) {
                var image = this.getAttribute('data-image');
                var item = this.closest('.gallery-item');
                
                fetch('/admin/website-cars/{{ $websiteCar->id }}/delete-gallery-image', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ image: image })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        item.remove();
                    }
                });
            }
        });
    });
});
</script>
@endpush
@endsection
